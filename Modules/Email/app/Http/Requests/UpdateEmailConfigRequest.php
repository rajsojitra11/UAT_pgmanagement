<?php

namespace Modules\Email\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmailConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user();
        $pgRule = Rule::exists('pg_management', 'id')->whereNull('deleted_at');

        if ($user && $user->hasRole('Pg_Admin')) {
            $pgRule->where('owner_id', $user->id);
        }

        return [
            'pg_id' => ['required', 'integer', $pgRule],
            'sender_email' => 'required|email',
            'sender_name' => 'nullable|string|max:255',
            'subject_prefix' => 'nullable|string|max:100',
            'status' => 'required|string|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'pg_id.required' => __('email::message.validation.pg_required'),
            'pg_id.exists' => __('email::message.validation.pg_invalid'),
            'sender_email.required' => __('email::message.validation.email_required'),
            'sender_email.email' => __('email::message.validation.email_invalid'),
            'status.required' => __('email::message.validation.status_required'),
            'status.in' => __('email::message.validation.status_invalid'),
        ];
    }
}
