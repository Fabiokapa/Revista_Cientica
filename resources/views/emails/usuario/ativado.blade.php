<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Ativação de Conta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #000000;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #011835;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <h2>Olá {{ $usuario->nome }},</h2>

    <p>A boa notícia é que sua conta foi <strong>ativada com sucesso</strong> 🎉.</p>

    <p>Agora você já pode acessar a plataforma normalmente.</p>

    <a href="{{ url('/') }}" class="button">Acessar o Sistema</a>

    <br><br>
    <p>Obrigado,</p>
    <p><strong>{{ config('app.name') }}</strong></p>
</body>
</html>
