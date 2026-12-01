<?php

namespace Modules\Complaint\Http\Requests;

use App\Traits\NormalizesDisplayDates;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintRequest extends FormRequest
{
    use NormalizesDisplayDates;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeDisplayDates(['complaint_date']);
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
            'room_id' => [
                'required',
                'integer',
                Rule::exists('pg_rooms', 'id')
                    ->whereNull('deleted_at')
                    ->where('pg_id', $this->input('pg_id')),
            ],
            'service_category_id' => ['required', 'integer', 'exists:service_categories,id,deleted_at,NULL'],
            'service_id' => ['required', 'integer', 'exists:services,id,deleted_at,NULL'],
            'complaint_date' => ['nullable', 'date'],
            'note' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'pg_id.required' => __('complaint::message.validation.pg_required'),
            'pg_id.exists' => __('complaint::message.validation.pg_invalid'),
            'room_id.required' => __('complaint::message.validation.room_required'),
            'room_id.exists' => __('complaint::message.validation.room_invalid'),
            'service_category_id.required' => __('complaint::message.validation.category_required'),
            'service_category_id.exists' => __('complaint::message.validation.category_invalid'),
            'service_id.required' => __('complaint::message.validation.service_required'),
            'service_id.exists' => __('complaint::message.validation.service_invalid'),
            'complaint_date.required' => __('complaint::message.validation.date_required'),
            'complaint_date.date' => __('complaint::message.validation.date_invalid'),
            'note.required' => __('complaint::message.validation.note_required'),
        ];
    }
}
