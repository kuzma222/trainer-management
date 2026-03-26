<?php

namespace App\Http\Requests;

use Carbon\Carbon;

use Illuminate\Foundation\Http\FormRequest;

class TimeLogUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $startStr = $this->input('start_time');
            $endStr = $this->input('end_time');

            try {
                $start = Carbon::createFromFormat('H:i', $startStr);
                $end = Carbon::createFromFormat('H:i', $endStr);

                if ($end->lessThanOrEqualTo($start)) {
                    $validator->errors()->add('end_time', 'End time must be after start time.');
                }
            } catch (\Throwable) {
                // date_format rule will handle formatting errors
            }
        });
    }
}

