<?php

namespace Modules\Login\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\FcmService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Modules\Login\Mail\OtpMail;
use Modules\Notification\Models\Notification;
use Modules\PgManagement\Models\PgManagement;
use Modules\Subscription\Models\Subscription;
use Modules\User\Models\User;

class AuthController extends Controller
{
    public function sendOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $user = $this->eligibleMobileUser($email);

        if (! $user) {
            return $this->genericAuthFailure();
        }

        DB::table('otps')->whereRaw('LOWER(email) = ?', [$email])->delete();

        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('otps')->insert([
            'email' => $email,
            'otp' => Hash::make($otp),
            'expires_at' => Carbon::now()->addMinutes(10),
            'used' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        try {
            Mail::to($email)->send(new OtpMail($otp, $user->name));
        } catch (\Throwable $e) {
            DB::table('otps')->whereRaw('LOWER(email) = ?', [$email])->delete();
            logger()->error('OTP email failed.', ['email' => hash('sha256', $email)]);

            return response()->json([
                'success' => false,
                'message' => 'OTP could not be sent. Please try again later.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to your email.',
        ]);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'fcm_token' => 'nullable|string|max:512',
            'device_name' => 'nullable|string|max:100',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $otp = (string) $request->input('otp');
        $user = $this->eligibleMobileUser($email);

        $record = DB::table('otps')
            ->whereRaw('LOWER(email) = ?', [$email])
            ->where('used', false)
            ->where('expires_at', '>=', Carbon::now())
            ->orderByDesc('id')
            ->first();

        if (! $user || ! $record || ! Hash::check($otp, (string) $record->otp)) {
            logger()->warning('OTP verification failed.', ['email' => hash('sha256', $email)]);

            return $this->genericAuthFailure();
        }

        $marked = DB::table('otps')
            ->where('id', $record->id)
            ->where('used', false)
            ->update(['used' => true, 'updated_at' => now()]);

        if ($marked !== 1) {
            logger()->warning('OTP replay rejected.', ['email' => hash('sha256', $email)]);

            return $this->genericAuthFailure();
        }

        return $this->authSuccessResponse($user, $this->issueMobileToken($user, $request));
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'fcm_token' => 'nullable|string|max:512',
            'device_name' => 'nullable|string|max:100',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $user = $this->eligibleMobileUser($email);

        if (! $user || ! Hash::check((string) $request->input('password'), (string) $user->password)) {
            return $this->genericAuthFailure(401);
        }

        return $this->authSuccessResponse($user, $this->issueMobileToken($user, $request));
    }

    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'message' => 'User fetched successfully.',
            'data' => [
                'id' => (string) $user->id,
                'public_id' => (string) ($user->public_id ?: $user->id),
                'name' => $user->name,
                'email' => $user->email,
                'mobile' => $user->mobile,
                'current_pg' => $user->current_pg ? (string) $user->current_pg : null,
                'current_pg_name' => $user->current_pg ? PgManagement::find($user->current_pg)?->pg_name : null,
                'permissions' => $user->getAllPermissions()->pluck('name')->values()->all(),
                'roles' => $user->getRoleNames()->values()->all(),
            ],
        ]);
    }

    public function updateCurrentPg(Request $request): JsonResponse
    {
        $request->validate([
            'pg_id' => 'required|integer|exists:pg_management,id',
        ]);

        $user = auth()->user();
        $pgId = $request->integer('pg_id');

        if ($user->hasRole('Pg_Admin')) {
            $pg = PgManagement::where('id', $pgId)->where('owner_id', $user->id)->exists();
            if (! $pg) {
                return response()->json([
                    'success' => false,
                    'message' => 'PG not found or access denied.',
                ], 403);
            }
        }

        $user->current_pg = $pgId;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Current PG updated.',
        ]);
    }

    public function updateDeviceToken(Request $request): JsonResponse
    {
        $request->validate([
            'fcm_token' => 'required|string|max:512',
            'device_name' => 'nullable|string|max:100',
        ]);

        $user = auth()->user();
        $user->fcm_token = $request->input('fcm_token');
        $user->device_name = $request->input('device_name');
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Device token updated.',
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = auth()->user();

        $user->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }

    private function eligibleMobileUser(string $email): ?User
    {
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user || $user->status !== 'Active' || $user->is_blocked || ! $user->hasRole('Pg_Admin')) {
            return null;
        }

        $hasActiveSubscription = Subscription::where('email', $email)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now()->toDateString())
            ->exists();

        return $hasActiveSubscription ? $user : null;
    }

    private function issueMobileToken(User $user, Request $request): string
    {
        if ($request->filled('fcm_token')) {
            $user->fcm_token = (string) $request->input('fcm_token');
        }

        if ($request->filled('device_name')) {
            $user->device_name = (string) $request->input('device_name');
        }

        $user->save();
        $user->tokens()->delete();

        $token = $user->createToken('mobile-app')->plainTextToken;

        try {
            Notification::create([
                'user_id' => $user->id,
                'type' => 'login',
                'title' => 'Login Successful',
                'body' => 'You have logged in successfully.',
            ]);
            app(FcmService::class)->sendToUser($user, 'Login Successful', 'You have logged in successfully.', ['type' => 'login']);
        } catch (\Throwable $e) {
            logger()->error('Login notification failed.', ['user_id' => $user->id]);
        }

        return $token;
    }

    private function authSuccessResponse(User $user, string $token): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'data' => [
                'id' => (string) $user->id,
                'public_id' => (string) ($user->public_id ?: $user->id),
                'name' => $user->name,
                'email' => $user->email,
                'mobile' => $user->mobile,
                'token' => $token,
                'current_pg' => $user->current_pg ? (string) $user->current_pg : null,
                'current_pg_name' => $user->current_pg ? PgManagement::find($user->current_pg)?->pg_name : null,
                'permissions' => $user->getAllPermissions()->pluck('name')->values()->all(),
                'roles' => $user->getRoleNames()->values()->all(),
                'app_version' => config('app.version'),
            ],
        ]);
    }

    private function genericAuthFailure(int $status = 422): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Unable to complete the request with the provided details.',
        ], $status);
    }
}
