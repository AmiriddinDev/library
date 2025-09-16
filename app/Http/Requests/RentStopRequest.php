<?php

namespace App\Http\Requests;

use App\Http\Enums\RentStatusEnum;
use Illuminate\Foundation\Http\FormRequest;

class RentStopRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'nullable|integer',
            'return_date' => 'nullable|date_format:Y-m-d H:i:s',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'status' => RentStatusEnum::FINISHED,
            'return_date' => now()->format('Y-m-d H:i:s')
        ]);
    }
}
