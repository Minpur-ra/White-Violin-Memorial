<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/trabalho_denis/img/Designer.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@400;500;600;700;800&family=Cinzel:wght@400..900&family=Fredericka+the+Great&family=Irish+Grover&family=Italianno&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400..900&family=Fredericka+the+Great&family=Irish+Grover&family=Italianno&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/trabalho_denis/css/style.css">
    <link rel="stylesheet" href="/trabalho_denis/css/footer.css">
    <title>White Violin Memorial</title>
</head>
<body>
    <div class="total">

    <img id="logo"
        src="/trabalho_denis/img/watermarked_img_17388037610903062384-removebg-preview 1.png"
        alt="Logo">

    <div class="inicio">

    <img class="moldura"
        src="/trabalho_denis/img/d22dc496-6f12-48ab-a2d8-a49c0ee0f1c8-removebg-preview 1.png">

    <div class="conteudo">

        <h1>
            Acesse o Painel Administrativo,
            gerencie homenagens, planos e muito mais!
        </h1>

        <img
        class="separador"
        src="/trabalho_denis/img/Gemini_Generated_Image_xeuicrxeuicrxeui-removebg-preview 2.png"
        alt="">

        <?php if (!empty($_SESSION['erro_login'])): ?>
    <div class="alerta-erro">
        <?= htmlspecialchars($_SESSION['erro_login']) ?>
    </div>
    <?php unset($_SESSION['erro_login']); ?>
<?php endif; ?>

        <form action="/trabalho_denis/login" method="POST">

            <div class="campo">
        <img src="/trabalho_denis/img/mail.png" alt="Email">
        <input
            type="email" id="email" name="email" placeholder="Usuário ou e-mail">
    </div>

    <div class="campo">
        <img src="/trabalho_denis/img/lock.png" alt="Senha">
        <input type="password" id="senha" name="senha" placeholder="Senha">
    </div>

            <button type="submit">Entrar →</button>

            <p id="cadastro">
                Não possui uma conta?
                <a href="/trabalho_denis/usuarios/adicionar">Cadastre-se</a>
            </p>

                
        </form>

    </div>

</div>

<?php if (!empty($erros)): ?>
    <ul>
    <?php foreach ($erros as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

</body>

<footer>

    <h3>  © 2026 White Violin Memorial - Todos os direitos reservados </h3>

    <p>
       Algumas histórias merecem ser lembradas para sempre.
    </p>

    <div class="links">
        <a href="/trabalho_denis/contato.html">Contato</a>
    </div>

</footer>
</html>

