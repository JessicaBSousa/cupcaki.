<?php
session_start();
include('conexao.php');

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}


if (isset($_GET['acao']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    if ($_GET['acao'] === 'mais' && isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id]['quantidade'] += 1;
    }

    if ($_GET['acao'] === 'menos' && isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id]['quantidade'] -= 1;
        if ($_SESSION['carrinho'][$id]['quantidade'] <= 0) {
            unset($_SESSION['carrinho'][$id]);
        }
    }

    if ($_GET['acao'] === 'remover' && isset($_SESSION['carrinho'][$id])) {
        unset($_SESSION['carrinho'][$id]);
    }

    header('Location: carrinho.php');
    exit();
}

$total = 0;
$total_itens = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total_itens += $item['quantidade'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Seu Carrinho - Delicias de Cupcakes</title>
<link rel="stylesheet" href="style.css">
<style>

table td {
    text-align: center;
}

/* Botões do carrinho */
table td a.botao {
    display: inline-block;
    padding: 5px 10px;
    text-decoration: none;
    background-color: #d6e5e6ff;
    color: #000000ff;
    border-radius: 6px;
    font-weight: bold;
    transition: 0.2s;
}

table td a.botao:hover {
    background-color: #62dd43ff;
    transform: translateY(-2px);
}


.quantidade-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px; 
}

.quantidade-num {
    font-weight: bold;
    font-size: 16px;
}
</style>
</head>
<body>


<header>
<div class="menu-bar">
    <h1>Delicias de Cupcakes</h1>
    <div class="menu-left">
        <a href="index.php" class="menu-link">Cardápio</a>
        <a href="info.php" class="menu-link">Info</a>
        <a href="contato.php" class="menu-link">Contato</a>
    </div>
</div>
</header>

<main>
<h2>🧁 Seu Carrinho</h2>

<?php if (!empty($_SESSION['carrinho'])): ?>
<table>
<tr>
<th>Produto</th>
<th>Preço Unitário</th>
<th>Quantidade</th>
<th>Subtotal</th>
<th>Ações</th>
</tr>
<?php foreach ($_SESSION['carrinho'] as $id => $item): 
$subtotal = $item['preco'] * $item['quantidade']; 
$total += $subtotal;
?>
<tr>
<td><?php echo htmlspecialchars($item['nome']); ?></td>
<td>R$ <?php echo number_format($item['preco'],2,',','.'); ?></td>
<td>
<div class="quantidade-container">
    <a class="botao" href="carrinho.php?acao=menos&id=<?php echo $id; ?>">−</a>
    <span class="quantidade-num"><?php echo $item['quantidade']; ?></span>
    <a class="botao" href="carrinho.php?acao=mais&id=<?php echo $id; ?>">+</a>
</div>
</td>
<td>R$ <?php echo number_format($subtotal,2,',','.'); ?></td>
<td>
<a class="botao" href="carrinho.php?acao=remover&id=<?php echo $id; ?>">Remover</a>
</td>
</tr>
<?php endforeach; ?>
<tr>
<th colspan="3">Total</th>
<th colspan="2">R$ <?php echo number_format($total,2,',','.'); ?></th>
</tr>
</table>
<div style="text-align:center; margin-top:20px;">
<a href="finalizar.php" class="botao">Prosseguir com a Compra</a>
</div>
<?php else: ?>
<p class="vazio">Seu carrinho está vazio 🛒</p>
<div style="text-align:center; margin-top:20px;">
<a href="index.php" class="botao">Voltar ao Cardápio</a>
</div>
<?php endif; ?>
</main>

<footer>
<p>© 2025 Delicias de Cupcakes</p>
</footer>
</body>
</html>
