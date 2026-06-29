<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreAvaliacaoExternaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'artigo_id'              => ['required', 'exists:artigos,id'],
            'revisor_externo_id'     => ['required', 'exists:users,id'],
            'comentario'             => ['nullable', 'string', 'max:2000'],
            'criterio_originalidade' => ['required', 'integer', 'min:1', 'max:5'],
            'criterio_relevancia'    => ['required', 'integer', 'min:1', 'max:5'],
            'criterio_clareza'       => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }

    public function messages(): array
    {
        return [
            'criterio_originalidade.min' => 'A nota de originalidade deve ser entre 1 e 5.',
            'criterio_originalidade.max' => 'A nota de originalidade deve ser entre 1 e 5.',
            'criterio_relevancia.min'    => 'A nota de relevância deve ser entre 1 e 5.',
            'criterio_relevancia.max'    => 'A nota de relevância deve ser entre 1 e 5.',
            'criterio_clareza.min'       => 'A nota de clareza deve ser entre 1 e 5.',
            'criterio_clareza.max'       => 'A nota de clareza deve ser entre 1 e 5.',
        ];
    }
}
