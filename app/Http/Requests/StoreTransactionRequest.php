<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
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
            'customer_id' => ['required', 'exists:customers,id'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999999.99'],
            'type' => ['required', 'in:give,receive'],
            'description' => ['nullable', 'string', 'max:5000'],
            'transaction_date' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'Please select a customer',
            'customer_id.exists' => 'Selected customer does not exist',
            'amount.required' => 'Amount is required',
            'amount.numeric' => 'Amount must be a number',
            'amount.min' => 'Amount must be greater than 0',
            'type.required' => 'Transaction type is required',
            'type.in' => 'Invalid transaction type',
            'transaction_date.before_or_equal' => 'Transaction date cannot be in the future',
        ];
    }

    protected function prepareForValidation()
    {
        // Set transaction_date to today if not provided
        if (! $this->transaction_date) {
            $this->merge([
                'transaction_date' => now()->format('Y-m-d'),
            ]);
        }
    }
}
