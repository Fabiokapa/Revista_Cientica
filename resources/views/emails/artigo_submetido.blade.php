<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Confirmação de Submissão</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Olá {{ $artigo->autor_nome }},</h2>

    <p>Sua submissão foi recebida com sucesso na <strong>{{ config('app.name') }}</strong>.</p>

    <p><strong>Título do Artigo:</strong> {{ $artigo->titulo }}</p>
    <p><strong>Data de submissão:</strong> {{ $artigo->created_at->format('d/m/Y H:i') }}</p>

    <p>Nossa equipe editorial irá avaliar sua submissão e você será notificado sobre o andamento.</p>

    <br>
    <p>Atenciosamente,</p>
    <p><strong>Equipa Editorial - {{ config('app.name') }}</strong></p>
</body>
</html>
