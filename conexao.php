<?php
$host = 'sql206.infinityfree.com';
$user = 'if0_40316888';
$pass = 'QjcXWSVI1HexiJD';  // mesma senha do vPanel
$db   = 'if0_40316888_lojadecupcakes';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
