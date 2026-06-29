<x-email-layout title="Artigo Atribuído para Revisão" accent="#0d6efd">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Novo artigo atribuído para revisão
    </p>

    <p>Olá, <strong>{{ $revisor->name ?? 'Revisor(a)' }}</strong>,</p>

    <p>
        Foi-lhe atribuído o seguinte artigo para revisão científica pela equipa editorial
        da <strong>Vanguarda Académica</strong>. A sua análise é fundamental para garantir
        a qualidade científica da revista.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 10px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Detalhes do artigo</p>
        <table cellpadding="0" cellspacing="0" border="0" width="100%">
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;width:140px;vertical-align:top;">Título</td>
                <td style="padding:4px 0;font-size:14px;color:#011835;font-weight:bold;">{{ $artigo->titulo }}</td>
            </tr>
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Autor</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">{{ $artigo->autor_nome }}</td>
            </tr>
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Área</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">{{ $artigo->area ?? '—' }}</td>
            </tr>
            <tr>
                <td style="padding:4px 0;font-size:14px;color:#6c757d;">Data de submissão</td>
                <td style="padding:4px 0;font-size:14px;color:#333;">{{ $artigo->created_at->format('d/m/Y') }}</td>
            </tr>
        </table>
    </div>

    <p style="font-size:14px;color:#555;">
        Por favor aceda à plataforma para consultar o manuscrito completo, aceitar
        o convite de revisão e preencher o formulário de avaliação.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('artigos.show', $artigo->id) }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Aceder ao artigo
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
