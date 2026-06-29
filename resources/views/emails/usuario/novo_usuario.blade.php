<x-email-layout title="Bem-vindo à Vanguarda Académica" accent="#ffbb70">

    <p style="font-size:22px;font-weight:bold;color:#011835;margin:0 0 20px;">
        A sua conta foi criada!
    </p>

    <p>Olá, <strong>{{ $usuario->name }}</strong>,</p>

    <p>
        A sua conta na <strong>Vanguarda Académica</strong> foi criada com sucesso.
        A partir de agora pode aceder à plataforma de gestão editorial com as credenciais abaixo.
    </p>

    <table width="100%" cellpadding="0" cellspacing="0" border="0"
           style="background:#f8f9fa;border-radius:6px;margin:24px 0;overflow:hidden;">
        <tr>
            <td style="padding:20px 24px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="padding:6px 0;font-size:14px;color:#6c757d;width:130px;">Utilizador:</td>
                        <td style="padding:6px 0;font-size:14px;color:#011835;font-weight:bold;">{{ $usuario->name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;font-size:14px;color:#6c757d;">E-mail:</td>
                        <td style="padding:6px 0;font-size:14px;color:#011835;font-weight:bold;">{{ $usuario->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;font-size:14px;color:#6c757d;">Senha:</td>
                        <td style="padding:6px 0;font-size:14px;color:#011835;font-weight:bold;font-family:monospace;letter-spacing:1px;">{{ $passwordPlain }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;font-size:14px;color:#6c757d;">Perfil:</td>
                        <td style="padding:6px 0;font-size:14px;color:#011835;font-weight:bold;">{{ ucfirst(str_replace('_', ' ', $usuario->tipo)) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div style="background:#fff3cd;border-left:4px solid #ffbb70;padding:14px 18px;border-radius:0 6px 6px 0;margin:0 0 24px;">
        <p style="margin:0;font-size:13px;color:#664d03;">
            <strong>Por segurança, recomendamos que altere a sua senha após o primeiro acesso.</strong>
        </p>
    </div>

    <div style="text-align:center;margin:32px 0;">
        <a href="{{ route('login') }}"
           style="display:inline-block;padding:14px 36px;background-color:#011835;color:#ffbb70;text-decoration:none;border-radius:6px;font-weight:bold;font-size:15px;letter-spacing:0.3px;">
            Aceder à plataforma
        </a>
    </div>

    <p style="font-size:13px;color:#6c757d;">
        Se não esperava receber este e-mail ou tem alguma dúvida, por favor contacte a equipa de administração.
    </p>

    <p>Atenciosamente,<br>
    <strong>Equipa Editorial — Vanguarda Académica</strong></p>

</x-email-layout>
