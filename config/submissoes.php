<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Disco de storage
    |--------------------------------------------------------------------------
    | Disco onde os ficheiros de submissão e revisão são guardados.
    */
    'disco' => 'public',

    /*
    |--------------------------------------------------------------------------
    | Pastas (relativas ao disco)
    |--------------------------------------------------------------------------
    | Convenção única: tudo sob `submissoes/` para evitar ficheiros espalhados.
    */
    'pastas' => [
        'manuscrito' => 'submissoes/manuscritos',
        'carta'      => 'submissoes/cartas',
        'outros'     => 'submissoes/outros',
        'revisado'   => 'submissoes/revisados',
    ],

    /*
    |--------------------------------------------------------------------------
    | Limites de upload (em KB)
    |--------------------------------------------------------------------------
    | Usados pelos FormRequest/validações em todas as rotas de submissão.
    | Os mesmos valores funcionam para criação e edição — não duplicar.
    */
    'limites_kb' => [
        'manuscrito' => 20480, // 20 MB
        'carta'      => 5120,  // 5 MB
        'outros'     => 10240, // 10 MB cada
        'revisado'   => 20480, // 20 MB
    ],
];