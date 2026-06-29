<x-email-layout title="Convite para Revisão Científica Externa" accent="#6f42c1">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Convite para revisão científica externa
    </p>

    <p>Olá, <strong>{{ $revisor->name }}</strong>,</p>

    <p>
        A equipa editorial da <strong>Vanguarda Académica</strong> tem o prazer de o(a)
        convidar para realizar a revisão científica externa do seguinte artigo:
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
        Para iniciar a sua avaliação, aceda à plataforma com as suas credenciais e consulte
        o manuscrito completo. A sua análise deve cobrir os seguintes critérios:
    </p>

    <table cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0 0 24px;">
        <tr>
            <td style="padding:6px 0;font-size:14px;color:#333;">
                <span style="color:#6f42c1;font-weight:bold;">•</span>&nbsp; Originalidade e contribuição científica (0–5 pontos)
            </td>
        </tr>
        <tr>
            <td style="padding:6px 0;font-size:14px;color:#333;">
                <span style="color:#6f42c1;font-weight:bold;">•</span>&nbsp; Relevância para a área (0–5 pontos)
            </td>
        </tr>
        <tr>
            <td style="padding:6px 0;font-size:14px;color:#333;">
                <span style="color:#6f42c1;font-weight:bold;">•</span>&nbsp; Clareza e rigor metodológico (0–5 pontos)
            </td>
        </tr>
    </table>

    <div style="background:#f3f0ff;border-left:4px solid #6f42c1;border-radius:4px;padding:14px 18px;margin:0 0 28px;">
        <p style="margin:0;font-size:13px;color:#4a3a6e;">
            <strong>Processo de revisão cega:</strong> A identidade do(s) autor(es) e do revisor são mantidas
            em confidencialidade durante todo o processo de avaliação.
        </p>
    </div>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('login') }}"
           style="display:inline-block;padding:14px 32px;background-color:#6f42c1;color:#ffffff;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Aceder à plataforma
        </a>
    </div>

    <p style="font-size:13px;color:#777;margin:0;">
        Se tiver dificuldades no acesso, contacte a equipa editorial respondendo a este e-mail.
    </p>

    <p style="margin-top:24px;">Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
