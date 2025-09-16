<?php

namespace App\Http\Requests;

use App\Http\Enums\RentStatusEnum;
use Illuminate\Foundation\Http\FormRequest;

class RentRequest extends FormRequest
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
            'status'        => 'nullable|integer',
            'book_id'   => 'required|integer|exists:books,id',
            'start_date'      => 'required|date_format:Y-m-d H:i:s',
            'end_date'       => 'required|date_format:Y-m-d H:i:s|after:start_date',
            'description' => 'nullable|string',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'status' => RentStatusEnum::RENT
        ]);
    }
}
