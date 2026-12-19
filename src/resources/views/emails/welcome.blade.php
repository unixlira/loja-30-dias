<!doctype html>
<html lang="pt-BR">
<body style="margin:0; padding:24px; background:#f6f5f2; font-family:Arial, sans-serif; color:#1f2328;">
    {{-- E-mail não lê o loja.css: o estilo vai direto em cada tag (inline) --}}
    <div style="max-width:520px; margin:0 auto; background:#ffffff; border-radius:12px; border-top:5px solid #f26b1d; padding:32px;">
        <h1 style="margin:0 0 8px; font-size:24px;">Olá, {{ $user->name }}!</h1>
        <p style="font-size:16px; line-height:1.6;">
            Sua conta na <strong>FerraKora</strong> foi criada. Agora você acompanha seus pedidos
            e compra mais rápido.
        </p>
        <p style="margin:28px 0;">
            <a href="{{ route('produtos.index') }}" style="background:#f26b1d; color:#ffffff; padding:14px 28px; border-radius:8px; text-decoration:none; font-weight:bold;">
                Ver produtos
            </a>
        </p>
        <p style="font-size:13px; color:#5b6470;">Você recebeu este e-mail porque criou uma conta com {{ $user->email }}.</p>
    </div>
</body>
</html>
