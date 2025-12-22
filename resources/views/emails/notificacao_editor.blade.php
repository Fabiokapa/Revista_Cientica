<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Atribuição de Artigo</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color:#f5f5f5;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#f5f5f5">
        <tr>
            <td align="center" style="padding: 30px 15px;">
                <!-- Container -->
                <table width="600" border="0" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                    
                    <!-- Cabeçalho -->
                    <tr>
                        <td align="center" bgcolor="#011835" style="padding: 20px;">
                            <h2 style="color:#ffbb70; font-size: 20px; margin:0;">Vanguarda Académica</h2>
                        </td>
                    </tr>

                    <!-- Conteúdo -->
                    <tr>
                        <td style="padding: 30px; color: #333;">
                            <h2 style="color:#011835; font-size: 20px; margin-bottom: 15px;">
                                Novo Artigo Atribuído
                            </h2>

                            <p style="font-size: 15px; color:#011835; line-height: 1.5;">
                                Prezado(a) <strong>{{ $editor_nome }}</strong>,
                            </p>

                            <p style="font-size: 15px; line-height: 1.6; color: #555;">
                                Você foi designado como <strong>Editor Responsável</strong> para o seguinte artigo submetido:
                            </p>

                            <p style="font-size: 15px; margin: 8px 0; color:#011835;"><strong>Título:</strong> {{ $titulo }}</p>
                            <p style="font-size: 15px; margin: 8px 0; color:#011835;"><strong>Autor:</strong> {{ $autor->nome }}</p>
                            
                            <p style="font-size: 15px; margin: 8px 0; color:#011835;"><strong>Resumo:</strong></p>
                            <p style="font-size: 14px; line-height: 1.6; color: #555; margin: 5px 0;">
                                {{ $resumo }}
                            </p>

                            <div style="text-align: center; margin: 30px 0;">
                                <a href="{{ $link }}" 
                                   style="display:inline-block; padding: 12px 20px; background:#011835; color:#ffffff; text-decoration:none; border-radius:6px; font-weight:bold; font-size:14px;">
                                    Acessar Artigo
                                </a>
                            </div>

                            <p style="font-size: 13px; line-height: 1.6; color: #777;">
                                Solicitamos que analise o artigo e inicie o processo editorial conforme os padrões da revista.
                            </p>
                        </td>
                    </tr>

                    <!-- Rodapé -->
                    <tr>
                        <td bgcolor="#f0f0f0" style="padding: 20px; text-align:center; font-size: 12px; color:#777;">
                            Atenciosamente,<br> {{ config('app.name') }}<br>
                            <span style="font-size:11px;">Este é um e-mail automático, por favor não responda.</span>
                        </td>
                    </tr>
                </table>
                <!-- Fim Container -->
            </td>
        </tr>
    </table>
</body>
</html>
