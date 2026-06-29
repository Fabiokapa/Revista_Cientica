<x-email-layout title="Novo Autor Registado" accent="#6f42c1">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Novo autor registado na plataforma
    </p>

    <p>Olá, <strong>Editor-chefe</strong>,</p>

    <p>
        Um novo autor acaba de se registar na <strong>Vanguarda Académica</strong>
        e aguarda verificação e activação de conta.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 10px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Dados do autor</p>
        <table cellpadding="0" cellspacing="0" border="0" width="100%">
            <tr>
                <td style="padding:5px 0;font-size:14px;color:#6c757d;width:130px;">Nome</td>
                <td style="padding:5px 0;font-size:14px;color:#011835;font-weight:bold;">{{ $autor->nome }}</td>
            </tr>
            <tr>
                <td style="padding:5px 0;font-size:14px;color:#6c757d;">E-mail</td>
                <td style="padding:5px 0;font-size:14px;color:#333;">{{ $autor->email }}</td>
            </tr>
            @if($autor->instituicao)
                <tr>
                    <td style="padding:5px 0;font-size:14px;color:#6c757d;">Instituição</td>
                    <td style="padding:5px 0;font-size:14px;color:#333;">{{ $autor->instituicao }}</td>
                </tr>
            @endif
            @if($autor->pais)
                <tr>
                    <td style="padding:5px 0;font-size:14px;color:#6c757d;">País</td>
                    <td style="padding:5px 0;font-size:14px;color:#333;">{{ $autor->pais }}</td>
                </tr>
            @endif
            @if($autor->area)
                <tr>
                    <td style="padding:5px 0;font-size:14px;color:#6c757d;">Área</td>
                    <td style="padding:5px 0;font-size:14px;color:#333;">{{ $autor->area }}</td>
                </tr>
            @endif
            @if($autor->orcid)
                <tr>
                    <td style="padding:5px 0;font-size:14px;color:#6c757d;">ORCID</td>
                    <td style="padding:5px 0;font-size:14px;color:#333;">{{ $autor->orcid }}</td>
                </tr>
            @endif
        </table>
    </div>

    <p style="font-size:14px;color:#555;">
        Por favor aceda ao painel de administração para verificar o perfil do autor
        e proceder à activação da conta.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('painel.autor.index') }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Gerir autores no painel
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Sistema Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
