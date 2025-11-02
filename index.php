<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$total_itens = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total_itens += $item['quantidade'];
}

$sql = "SELECT * FROM cupcakes";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Delícias de Cupcake</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if (isset($_SESSION['mensagem'])) {
    echo "<div class='mensagem-sucesso'>" . $_SESSION['mensagem'] . "</div>";
    unset($_SESSION['mensagem']);
}
?>

<header>
<div class="menu-bar">
<h1>Delícias de Cupcake</h1>
<div class="menu-left">
<a href="index.php" class="ativo">Cardápio</a>
<a href="info.php">Info</a>
<a href="contato.php">Contato</a>
</div>
<a href="carrinho.php" class="botao-carrinho">
<?php echo "🛒 Carrinho (" . $total_itens . ")"; ?>
</a>
</div>
</header>

<main>
<h2 style="text-align:center; color:#333;">Cardápio de Cupcakes</h2>

<?php if ($resultado && $resultado->num_rows > 0): ?>
<div class="grade">
<?php while ($row = $resultado->fetch_assoc()): ?>
<div class="item">
<img src="<?php echo htmlspecialchars($row['imagem']); ?>" alt="<?php echo htmlspecialchars($row['nome']); ?>">
<h3><?php echo htmlspecialchars($row['nome']); ?></h3>
<p>R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></p>
<a href="adicionar_carrinho.php?id=<?php echo $row['id']; ?>" class="botao">Adicionar</a>
</div>
<?php endwhile; ?>
</div>
<?php else: ?>
<p style="text-align:center;">Nenhum cupcake disponível no momento.</p>
<?php endif; ?>

</main>

<footer>
<p>© 2025 Delícias de Cupcake</p>
</footer>
</body>
</html>
