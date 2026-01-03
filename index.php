<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bispo Móveis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Fundo cinza claro */
            height: 100vh; /* Ocupa a altura toda da tela */
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px; /* Largura máxima do cartão */
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4 class="mb-0">Bispo Móveis</h4>
                <small>Gestão de Vendas</small>
            </div>
            <div class="card-body p-4">
                
                <?php if (isset($_GET['erro'])): ?>
                    <div class="alert alert-danger text-center mb-3">
                        E-mail ou senha incorretos!
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['sem_acesso'])): ?>
                    <div class="alert alert-warning text-center mb-3">
                        Faça login para continuar.
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted">E-mail</label>
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="admin@bispo.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted">Senha</label>
                        <input type="password" name="senha" class="form-control form-control-lg" placeholder="******" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100">Entrar no Sistema</button>
                </form>
            </div>
            <div class="card-footer text-center bg-white py-3">
                <small class="text-muted">&copy; <?php echo date('Y'); ?> Sistema Interno</small>
            </div>
        </div>
    </div>

</body>
</html>