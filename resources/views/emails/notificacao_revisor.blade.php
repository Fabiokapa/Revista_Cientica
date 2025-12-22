<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Novo Artigo para Revisão</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>Olá {{ $artigo->revisor->name }},</h2>

    <p>Você foi designado para revisar o seguinte artigo:</p>

    <p><strong>Título:</strong> {{ $artigo->titulo }}</p>
    <p><strong>Autor:</strong> {{ $artigo->autor_nome }}</p>
    <p><strong>Data de submissão:</strong> {{ $artigo->created_at->format('d/m/Y') }}</p>

    <p>Por favor, acesse o sistema para realizar a revisão.</p>

    <p>
        <a href="{{ route('artigos.show', $artigo->id) }}" 
           style="display:inline-block; padding:10px 20px; background:#0d6efd; color:#fff; text-decoration:none; border-radius:5px;">
           Visualizar Artigo
        </a>
    </p>

    <br>
    <p>Atenciosamente,</p>
    <p><strong>Equipa Editorial - {{ config('app.name') }}</strong></p>
</body>
</html>
