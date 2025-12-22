<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Conta Desativada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #000000;
        }
        .highlight {
            font-weight: bold;
            color: #e53935; /* vermelho para indicar alerta */
        }
    </style>
</head>
<body>
    <h2>Olá {{ $usuario->nome }},</h2>

    <p>Informamos que sua conta foi <span class="highlight">desativada ❌</span>.</p>

    <p>Você não poderá acessar o sistema até que seja reativada pelo administrador.</p>

    <p>Se acredita que isso foi um engano, entre em contato com o suporte.</p>

    <br>
    <p>Obrigado,</p>
    <p><strong>{{ config('app.name') }}</strong></p>
</body>
</html>
