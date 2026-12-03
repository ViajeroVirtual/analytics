<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Strip spaces and dashes from the card number before validating it.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'card_number' => preg_replace('/\D/', '', (string) $this->input('card_number')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'regex:/^\d{5}$/'],
            'card_holder' => ['required', 'string', 'max:255'],
            'card_number' => ['required', 'digits_between:13,19'],
            'card_expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\/\d{2}$/'],
            'card_cvc' => ['required', 'digits_between:3,4'],
            'save_address' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'shipping_name' => 'nombre del destinatario',
            'shipping_phone' => 'teléfono',
            'shipping_address' => 'dirección',
            'shipping_city' => 'ciudad',
            'shipping_postal_code' => 'código postal',
            'card_holder' => 'titular de la tarjeta',
            'card_number' => 'número de tarjeta',
            'card_expiry' => 'caducidad',
            'card_cvc' => 'CVC',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'shipping_postal_code.regex' => 'El código postal debe tener 5 dígitos.',
            'card_expiry.regex' => 'La caducidad debe tener el formato MM/AA.',
        ];
    }
}
