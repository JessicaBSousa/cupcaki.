<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Calculei o total de itens no carrinho
$total_itens = 0;
if (isset($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $item) {
        $total_itens += $item['quantidade'];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sobre Nós - Delícias de Cupcake</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="menu-bar">
        <h1>Delícias de Cupcake</h1>

        <div class="menu-left">
            <a href="index.php">Cardápio</a>
            <a href="info.php" class="ativo">Info</a>
            <a href="contato.php">Contato</a>
        </div>

        <a href="carrinho.php" class="botao-carrinho">
            🛒 Carrinho (<?= $total_itens ?>)
        </a>
    </div>
</header>

<main>
    <h2>Nossa História</h2>
    <p>Nossa paixão por cupcakes vem de gerações, com receitas de família passadas de mãe para filha.</p>
    <p>Em 2025, transformamos esse amor em nossa própria loja, usando 
        <strong>ingredientes de primeira qualidade</strong>: manteiga pura, cacau belga e frutas frescas selecionadas.
    </p>
    <p>Cada cupcake é feito com carinho para adoçar o seu dia! 🧁💖</p>
</main>

<footer>
    <p>© 2025 Delícias de Cupcake</p>
</footer>

</body>
</html>
