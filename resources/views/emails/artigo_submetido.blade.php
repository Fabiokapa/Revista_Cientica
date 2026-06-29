<x-email-layout title="Submissão Recebida" accent="#0d6efd">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Submissão recebida com sucesso
    </p>

    <p>Olá, <strong>{{ $artigo->autor_nome }}</strong>,</p>

    <p>
        A sua submissão foi recebida com sucesso pela <strong>Vanguarda Académica</strong>.
        A equipa editorial irá proceder à análise do seu trabalho e será notificado(a)
        sobre o estado ao longo do processo.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 10px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Detalhes da submissão</p>
        <table cellpadding="0" cellspacing="0" border="0" width="100%">
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;width:140px;">Título</td>
                <td style="padding:4px 0;font-size:14px;color:#011835;font-weight:bold;">{{ $artigo->titulo }}</td>
            </tr>
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Área</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">{{ $artigo->area ?? '—' }}</td>
            </tr>
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Data de submissão</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">{{ $artigo->created_at->format('d/m/Y \à\s H:i') }}</td>
            </tr>
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Estado</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">Em análise</td>
            </tr>
        </table>
    </div>

    <p style="font-size:14px;color:#555;">
        Pode acompanhar o estado da sua submissão a qualquer momento no painel do autor.
        O processo de avaliação por pares pode demorar algumas semanas.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('painel.painel_autor.minhas_submicoes') }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Ver as minhas submissões
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
