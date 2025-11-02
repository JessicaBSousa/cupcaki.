<?php
session_start();
include('conexao.php');

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = htmlspecialchars($_POST['nome']);
    $cpf = htmlspecialchars($_POST['cpf']);
    $contato = htmlspecialchars($_POST['contato']);
    $email = htmlspecialchars($_POST['email']);
    $endereco = htmlspecialchars($_POST['endereco']);

    // Inseri para arrumar os campos e restringir número de informação e tipo
    $erro = '';
    if (!preg_match("/^[A-Za-zÀ-ÿ\s]{3,60}$/u", $nome)) {
        $erro = "❌ Nome inválido — use apenas letras (3 a 60 caracteres).";
    } elseif (!preg_match("/^\d{8,11}$/", $cpf)) {
        $erro = "❌ CPF inválido — digite apenas números (8 a 11 dígitos).";
    } elseif (!preg_match("/^\d{8,11}$/", $contato)) {
        $erro = "❌ Contato inválido — digite apenas números (8 a 11 dígitos).";
    }

    if ($erro) {
       
        $mensagem = $erro;
    } else {
        $mensagem = "✅ Pedido finalizado com sucesso! Obrigado, $nome. Entraremos em contato pelo número informado. Endereço para entrega: $endereco.";
        $_SESSION['carrinho'] = [];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Finalizar Pedido</title>
<link rel="stylesheet" href="style.css">

<script>

function validarNome(input) {
    input.value = input.value.replace(/[^a-zA-Z\u00C0-\u017F\s]/g, '').substring(0, 60);
}

/* Permite apenas números e limita comprimento */
function validarNumeros(input, maxLen) {
    input.value = input.value.replace(/\D/g, '').substring(0, maxLen);
}
</script>
</head>
<body>
  <header class="finalizar-header">

<header>
<h1>Delicias de Cupcakes</h1>
<nav>
<a href="info.php">Info</a>
<a href="index.php">Cardápio</a>
<a href="carrinho.php">Carrinho</a>
</nav>
</header>
<main>
<h2>Finalizar Pedido 🧾</h2>

<?php if ($mensagem): ?>
<p class="mensagem"><?php echo nl2br($mensagem); ?></p>
<a href="index.php" class="botao">Voltar ao Cardápio</a>
<?php else: ?>
<form method="post" class="formulario">
<label>Nome:</label>
<input type="text" name="nome" required oninput="validarNome(this)" maxlength="60" placeholder="Seu nome completo">

<label>CPF:</label>
<input type="text" name="cpf" required oninput="validarNumeros(this,11)" maxlength="11" placeholder="Somente números">

<label>Contato:</label>
<input type="text" name="contato" required oninput="validarNumeros(this,11)" maxlength="11" placeholder="Somente números">

<label>Email:</label>
<input type="email" name="email" required>

<label>Endereço (Rua, nº, Bairro, Cidade):</label>
<input type="text" name="endereco" placeholder="Ex: Rua das Flores, 123 - Centro, São Paulo/SP" required>

<button type="submit" class="botao">Finalizar Compra</button>
</form>
<?php endif; ?>
</main>
<footer>
<p>© 2025 Delicias de Cupcakes</p>
</footer>
</body>
</html>
