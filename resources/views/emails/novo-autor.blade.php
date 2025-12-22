<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Novo Autor Registrado</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" style="background:#ffffff; padding:20px; border-radius:6px;">
                    <tr>
                        <td>
                            <h2 style="color:#2c3e50;">Novo Autor Registrado</h2>

                            <p>Olá, <strong>Administrador</strong>,</p>

                            <p>Um novo autor acabou de se registrar no sistema.</p>

                            <hr>

                            <p><strong>Nome:</strong> {{ $autor->nome }}</p>
                            <p><strong>Email:</strong> {{ $autor->email }}</p>
                            <p><strong>Instituição:</strong> {{ $autor->instituicao }}</p>
                            <p><strong>País:</strong> {{ $autor->pais }}</p>

                            <br>

                            <a href="{{ url('/admin/autores/' . $autor->id) }}"
                               style="display:inline-block; padding:10px 15px; background:#1d4ed8; color:#ffffff; text-decoration:none; border-radius:4px;">
                                Ver Autor
                            </a>

                            <br><br>

                            <p style="font-size:12px; color:#777;">
                                Este é um email automático do sistema editorial.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>
</html>
