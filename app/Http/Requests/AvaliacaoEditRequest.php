<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class AvaliacaoEditRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'artigo_revisado' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'max:' . config('submissoes.limites_kb.revisado')],
            'edicao_id'       => ['required', 'exists:edicoes,id'],
            'introducao'      => ['nullable', 'string'],
            'artigo_id'       => ['required', 'exists:artigos,id'],
        ];
    }
}
