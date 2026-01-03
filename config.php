<?php
$host = 'localhost'; // O MySQL está rodando na sua máquina local (XAMPP)
$db   = 'bispo_moveis';
$user = 'root';
$pass = ''; // Padrão XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>