<?php
require 'config.php';
$senhaHash = password_hash('123456', PASSWORD_DEFAULT);
$sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('Admin', 'admin@bispo.com', '$senhaHash')";
$pdo->query($sql);
echo "Usuário criado! Login: admin@bispo.com / Senha: @ndersonuber";
?>