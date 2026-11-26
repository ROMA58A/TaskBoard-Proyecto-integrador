<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransaccionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'comercio_id' => ['required', 'integer', 'exists:comercios,id'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'metodo' => ['required', Rule::in(['tarjeta', 'transferencia', 'billetera'])],
            'cliente_nombre' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }
}
