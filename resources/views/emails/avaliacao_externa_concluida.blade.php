<x-email-layout title="Avaliação externa concluída" accent="#6f42c1">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        Avaliação externa concluída
    </p>

    <p>Olá,</p>

    <p>
        O revisor externo <strong>{{ $revisor->name }}</strong> concluiu a avaliação científica
        do seguinte artigo:
    </p>

    <!-- Artigo -->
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
        </table>
    </div>

    <!-- Resultados da avaliação -->
    <p style="font-size:14px;font-weight:bold;color:#011835;margin:0 0 12px;">Resultados da avaliação</p>

    <table cellpadding="0" cellspacing="0" border="0" width="100%"
           style="border-collapse:collapse;margin:0 0 24px;">
        <tr style="background:#f3f0ff;">
            <td style="padding:10px 16px;font-size:14px;color:#333;border:1px solid #e0d8ff;">Originalidade e contribuição científica</td>
            <td style="padding:10px 16px;font-size:14px;color:#6f42c1;font-weight:bold;border:1px solid #e0d8ff;text-align:center;width:80px;">
                {{ $avaliacao->criterio_originalidade }}/5
            </td>
        </tr>
        <tr>
            <td style="padding:10px 16px;font-size:14px;color:#333;border:1px solid #e0d8ff;">Relevância para a área</td>
            <td style="padding:10px 16px;font-size:14px;color:#6f42c1;font-weight:bold;border:1px solid #e0d8ff;text-align:center;width:80px;">
                {{ $avaliacao->criterio_relevancia }}/5
            </td>
        </tr>
        <tr style="background:#f3f0ff;">
            <td style="padding:10px 16px;font-size:14px;color:#333;border:1px solid #e0d8ff;">Clareza e rigor metodológico</td>
            <td style="padding:10px 16px;font-size:14px;color:#6f42c1;font-weight:bold;border:1px solid #e0d8ff;text-align:center;width:80px;">
                {{ $avaliacao->criterio_clareza }}/5
            </td>
        </tr>
        <tr style="background:#011835;">
            <td style="padding:10px 16px;font-size:14px;color:#ffbb70;font-weight:bold;border:1px solid #011835;">Nota total</td>
            <td style="padding:10px 16px;font-size:16px;color:#ffbb70;font-weight:bold;border:1px solid #011835;text-align:center;">
                {{ $avaliacao->nota_final }}/15
            </td>
        </tr>
    </table>

    @if($avaliacao->comentario)
    <p style="font-size:14px;font-weight:bold;color:#011835;margin:0 0 8px;">Comentário do revisor</p>
    <div style="background:#f8f9fa;border-left:4px solid #6f42c1;border-radius:4px;padding:14px 18px;margin:0 0 28px;">
        <p style="margin:0;font-size:14px;color:#333;line-height:1.7;">{{ $avaliacao->comentario }}</p>
    </div>
    @endif

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('artigos.show', $artigo->id) }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Ver artigo na plataforma
        </a>
    </div>

    <p style="margin-top:24px;">Atenciosamente,<br>
    <strong>Sistema Vanguarda Académica</strong></p>

</x-email-layout>
