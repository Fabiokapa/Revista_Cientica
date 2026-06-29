<x-email-layout title="Revisão Solicitada" accent="#fd7e14">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        O seu artigo requer revisão
    </p>

    <p>Olá, <strong>{{ $artigo->autor_nome }}</strong>,</p>

    <p>
        A equipa de avaliação da <strong>Vanguarda Académica</strong> analisou o seu artigo
        e concluiu que são necessárias <strong style="color:#fd7e14;">revisões</strong> antes de poder
        avançar para a próxima etapa do processo editorial.
    </p>

    <div style="background:#f8f9fa;border:1px solid #dee2e6;border-radius:6px;padding:18px 22px;margin:24px 0;">
        <p style="margin:0 0 6px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Artigo em revisão</p>
        <p style="margin:0;font-size:16px;font-weight:bold;color:#011835;">{{ $artigo->titulo }}</p>

        <div style="margin-top:14px;padding-top:14px;border-top:1px solid #dee2e6;">
            <table cellpadding="0" cellspacing="0" border="0" width="100%">
                <tr>
                    <td style="padding:3px 0;font-size:13px;color:#6c757d;width:160px;">Nota da avaliação</td>
                    <td style="padding:3px 0;font-size:13px;color:#333;">{{ $avaliacao->nota_final }} / 15</td>
                </tr>
                <tr>
                    <td style="padding:3px 0;font-size:13px;color:#6c757d;">Originalidade</td>
                    <td style="padding:3px 0;font-size:13px;color:#333;">{{ $avaliacao->criterio_originalidade }} / 5</td>
                </tr>
                <tr>
                    <td style="padding:3px 0;font-size:13px;color:#6c757d;">Relevância</td>
                    <td style="padding:3px 0;font-size:13px;color:#333;">{{ $avaliacao->criterio_relevancia }} / 5</td>
                </tr>
                <tr>
                    <td style="padding:3px 0;font-size:13px;color:#6c757d;">Clareza</td>
                    <td style="padding:3px 0;font-size:13px;color:#333;">{{ $avaliacao->criterio_clareza }} / 5</td>
                </tr>
            </table>
        </div>

        @if($avaliacao->comentario)
            <div style="margin-top:14px;padding-top:14px;border-top:1px solid #dee2e6;">
                <p style="margin:0 0 6px;font-size:13px;color:#6c757d;text-transform:uppercase;letter-spacing:.8px;">Comentários do revisor</p>
                <p style="margin:0;font-size:14px;color:#555;line-height:1.6;font-style:italic;">
                    "{{ $avaliacao->comentario }}"
                </p>
            </div>
        @endif
    </div>

    <p>
        Por favor aceda à plataforma para submeter uma versão revista do seu artigo,
        tendo em conta as observações da avaliação.
    </p>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('painel.painel_autor.minhas_submicoes') }}"
           style="display:inline-block;padding:14px 32px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Aceder às minhas submissões
        </a>
    </div>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
