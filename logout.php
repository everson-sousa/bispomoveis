<?php
session_start();
session_destroy(); // Destroi todas as variáveis de sessão
header("Location: index.php"); // Manda de volta para o login
exit;
?>