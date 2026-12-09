<!DOCTYPE html>
<html lang="en">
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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@400;500;600;700;800&family=Cinzel:wght@400..900&family=Fredericka+the+Great&family=Irish+Grover&family=Italianno&family=Kapakana:wght@300..400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/trabalho_denis/css/vela.css">
    <link rel="stylesheet" href="/trabalho_denis/css/geral.css">
    <link rel="stylesheet" href="/trabalho_denis/css/footer.css">
    <title>Acenda uma Vela</title>
</head>
<body>

    <header>
        <div class="nav">
            <img id="logo"
                src="img/watermarked_img_17388037610903062384-removebg-preview 1.png"
                alt="Logo">
                <img class="separador"
                src="img/Line 2.png"
                alt="Separador">
      
            <a href="inicio.html">Início</a>
            <a href="memorial.html">Memorial Hargreeves</a>
            <a class="onde" href="vela.html">Acenda uma Vela</a>
            <a href="contato.html">Contato</a>
      </div>
    </header>

    <div class="pagina-homenagens">
    <h1>Acender uma vela</h1>

    <?php if (!empty($erro)): ?>
        <p class="erro"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form action="/trabalho_denis/homenagens/adicionar" method="POST"
          enctype="multipart/form-data" class="form-vela">

        <label for="nome_homenageado">Nome da pessoa</label>
        <input type="text" id="nome_homenageado" name="nome_homenageado" required>

        <label for="foto" class="upload-foto">
            <span id="texto-foto">Escolher foto</span>
        </label>
        <input type="file" id="foto" name="foto" accept="image/*" required>

        <button type="submit" class="btn-acender">Acender</button>
    </form>
</div>


<script>
document.getElementById('foto').addEventListener('change', function() {
    const nome = this.files[0] ? this.files[0].name : 'Escolher foto';
    document.getElementById('texto-foto').textContent = nome;
});
</script>
    </body>

    <footer>

    <h3>  © 2026 White Violin Memorial - Todos os direitos reservados </h3>

    <p>
       Algumas histórias merecem ser lembradas para sempre.
    </p>

    <div class="links">
        <a href="contato.html">Contato</a>
        <a href="/trabalho_denis/logout">Sair</a>
    </div>

</footer>