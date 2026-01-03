<?php
require 'config.php';

// A senha que você quer usar (a mesma que você tentou no banco)
$senha_que_voce_quer = '@ndersonuber';
$email_do_admin = 'admin@bispo.com';

// Aqui o PHP cria a criptografia segura
$senha_criptografada = password_hash($senha_que_voce_quer, PASSWORD_DEFAULT);

try {
    // Atualiza o banco com a senha correta (criptografada)
    $stmt = $pdo->prepare("UPDATE usuarios SET senha = :senha WHERE email = :email");
    $stmt->execute([
        'senha' => $senha_criptografada,
        'email' => $email_do_admin
    ]);

    echo "<h1>Senha Corrigida! ✅</h1>";
    echo "Agora a senha no banco não é mais texto puro, é um hash seguro.<br>";
    echo "Tente logar com: <strong>$senha_que_voce_quer</strong>";
    echo "<br><br><a href='index.php'>Ir para Login</a>";

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>