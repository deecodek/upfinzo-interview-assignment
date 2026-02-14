<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanDetailRequest extends FormRequest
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
            'client_id' => 'required|integer',
            'number_of_payments' => 'required|integer|min:1',
            'first_payment_date' => 'required|date',
            'last_payment_date' => 'required|date|after_or_equal:first_payment_date',
            'loan_amount' => 'required|numeric|min:0',
        ];
    }
}
