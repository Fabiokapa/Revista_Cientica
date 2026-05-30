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
            'data_avaliacao'         => ['required', 'date'],
            'nota_final'             => ['required', 'integer', 'max:15'],
        ];
    }
}
