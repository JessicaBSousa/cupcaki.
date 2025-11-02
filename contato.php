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
    <title>Contato - Delícias de Cupcake</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="menu-bar">
        <h1>Delícias de Cupcake</h1>

        <div class="menu-left">
            <a href="index.php">Cardápio</a>
            <a href="info.php">Info</a>
            <a href="contato.php" class="ativo">Contato</a>
        </div>

        <a href="carrinho.php" class="botao-carrinho">
            🛒 Carrinho (<?= $total_itens ?>)
        </a>
    </div>
</header>

<main>
    <h2>Contato e Encomendas</h2>
    <p>📞 (11) 99999-9999</p>
    <p>📧 contato@deliciasdecupcake.com</p>
    <p>🏠 Rua das Delícias, 123 - São Paulo/SP</p>
</main>

<footer>
    <p>© 2025 Delícias de Cupcake</p>
</footer>

</body>
</html>
