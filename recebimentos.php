<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}
require 'config.php';

// --- LÓGICA DE DAR BAIXA ---
// Se clicou no botão "Confirmar Recebimento"
if (isset($_GET['baixa_id'])) {
    $id_para_baixa = $_GET['baixa_id'];
    // Atualiza status para 'recebido'
    $stmt = $pdo->prepare("UPDATE vendas SET status_recebimento = 'recebido' WHERE id = :id");
    $stmt->execute(['id' => $id_para_baixa]);
    
    // Redireciona para limpar a URL e mostrar msg sucesso
    header("Location: recebimentos.php?msg=sucesso");
    exit;
}

// Busca apenas vendas PENDENTES ordenadas pela data de repasse (mais urgentes primeiro)
$sql = "SELECT id, produto, previsao_repasse, (valor_venda - custo_fabrica - valor_frete) as lucro_previsto 
        FROM vendas 
        WHERE status_recebimento = 'pendente' 
        ORDER BY previsao_repasse ASC";
$stmt = $pdo->query($sql);
$pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recebimentos - Bispo Móveis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">

<nav class="navbar navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="text-white text-decoration-none">
            <i class="bi bi-arrow-left me-2"></i> Voltar
        </a>
        <span class="navbar-brand mb-0 h1 fs-6">Controle de Repasses</span>
        <div style="width: 60px;"></div> </div>
</nav>

<div class="container mt-3">

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Dinheiro no bolso! Venda marcada como recebida.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h6 class="text-muted text-uppercase small mb-3">
        Pendentes (<?php echo count($pendentes); ?>)
    </h6>

    <?php if(count($pendentes) == 0): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-check-circle fs-1 text-success"></i>
            <p class="mt-2">Tudo recebido! Nenhuma pendência.</p>
        </div>
    <?php endif; ?>

    <div class="d-grid gap-3">
        <?php foreach($pendentes as $item): 
            $data = new DateTime($item['previsao_repasse']);
            $hoje = new DateTime();
            // Se a data já passou, destaca em vermelho
            $atrasado = $data < $hoje ? 'border-danger' : 'border-0';
            $texto_data = $data < $hoje ? 'text-danger fw-bold' : 'text-muted';
        ?>
        
        <div class="card shadow-sm <?php echo $atrasado; ?>">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="mb-0 fw-bold"><?php echo $item['produto']; ?></h6>
                        <small class="<?php echo $texto_data; ?>">
                            <i class="bi bi-calendar-event"></i> 
                            Previsto: <?php echo $data->format('d/m/Y'); ?>
                        </small>
                    </div>
                    <span class="badge bg-light text-dark border">
                        ID #<?php echo $item['id']; ?>
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted d-block">Valor Líquido</small>
                        <span class="fs-5 fw-bold text-success">
                            R$ <?php echo number_format($item['lucro_previsto'], 2, ',', '.'); ?>
                        </span>
                    </div>
                    
                    <a href="recebimentos.php?baixa_id=<?php echo $item['id']; ?>" 
                       class="btn btn-outline-success btn-sm px-3"
                       onclick="return confirm('Confirmar que o dinheiro caiu na conta?')">
                        <i class="bi bi-cash-coin me-1"></i> Recebi
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>