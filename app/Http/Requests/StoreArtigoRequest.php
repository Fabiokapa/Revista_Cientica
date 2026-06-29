<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreArtigoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('autor')->check();
    }

    public function rules(): array
    {
        $maxManuscrito = config('submissoes.limites_kb.manuscrito');
        $maxCarta      = config('submissoes.limites_kb.carta');
        $maxOutros     = config('submissoes.limites_kb.outros');

        return [
            'titulo'        => ['required', 'string', 'max:200'],
            'resumo'        => ['required', 'string', 'max:2000'],
            'area'          => ['required', 'string', 'max:100'],
            'autor_nome'    => ['required', 'string', 'max:100'],
            'autor_email'   => ['required', 'email', 'max:100'],
            'manuscrito'    => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:' . $maxManuscrito],
            'carta'         => ['nullable', 'file', 'mimes:pdf,docx', 'max:' . $maxCarta],
            'outros'        => ['nullable', 'array', 'max:10'],
            'outros.*'      => ['file', 'mimes:pdf,docx,jpg,jpeg,png', 'max:' . $maxOutros],
            'originalidade' => ['required', 'accepted'],
            'palavras'      => ['nullable', 'string', 'max:500'],
            'keywords'      => ['nullable', 'string', 'max:500'],
            'introducao'    => ['nullable', 'string'],

            'coautores'                          => ['nullable', 'array', 'max:20'],
            'coautores.*.nome'                   => ['required_with:coautores', 'string', 'max:150'],
            'coautores.*.email'                  => ['required_with:coautores', 'email', 'max:150'],
            'coautores.*.orcid'                  => ['nullable', 'string', 'regex:/^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/'],
            'coautores.*.instituicao'            => ['nullable', 'string', 'max:200'],
            'coautores.*.autor_correspondente'   => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'manuscrito.mimetypes'           => 'O manuscrito deve ser um ficheiro PDF válido.',
            'originalidade.accepted'         => 'Deve declarar a originalidade do artigo.',
            'coautores.*.orcid.regex'        => 'O ORCID deve seguir o formato 0000-0000-0000-0000.',
            'coautores.*.email.email'        => 'Indique um email válido para cada coautor.',
            'coautores.*.nome.required_with' => 'Cada coautor precisa de nome.',
        ];
    }
}
