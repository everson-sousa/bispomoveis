<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

require 'config.php';

// --- LÓGICA DE EXCLUSÃO ---
if (isset($_GET['excluir_id'])) {
    $id = $_GET['excluir_id'];
    $stmt = $pdo->prepare("DELETE FROM vendas WHERE id = :id");
    $stmt->execute(['id' => $id]);
    header("Location: vendas.php?msg=excluido");
    exit;
}

// --- FILTRO DE MÊS ---
// Se o usuário selecionou um mês, usa ele. Se não, usa o mês atual.
$mes_filtro = $_GET['mes'] ?? date('Y-m');

// Busca todas as vendas DO MÊS SELECIONADO
$sql = "SELECT id, data_venda, produto, valor_venda, custo_fabrica, valor_frete, status_recebimento,
       (valor_venda - custo_fabrica - valor_frete) as lucro_liquido
       FROM vendas 
       WHERE DATE_FORMAT(data_venda, '%Y-%m') = :mes
       ORDER BY data_venda DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['mes' => $mes_filtro]);
$vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Gera lista dos últimos 12 meses para o dropdown
$lista_meses = [];
for ($i = 0; $i < 12; $i++) {
    $lista_meses[] = date('Y-m', strtotime("-$i months")); // Ex: 2026-01, 2025-12...
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico Completo - Bispo Móveis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">

<nav class="navbar navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="text-white text-decoration-none">
            <i class="bi bi-arrow-left me-2"></i> Voltar
        </a>
        <span class="navbar-brand mb-0 h1 fs-6">Relatório Detalhado</span>
        <div style="width: 60px;"></div>
    </div>
</nav>

<div class="container mt-4">

    <form class="row mb-4 align-items-center" method="GET">
        <div class="col-auto">
            <label class="fw-bold text-muted">Filtrar Período:</label>
        </div>
        <div class="col-auto">
            <select name="mes" class="form-select" onchange="this.form.submit()">
                <?php foreach($lista_meses as $m): 
                    $nome_mes = date('m/Y', strtotime($m . '-01'));
                ?>
                    <option value="<?php echo $m; ?>" <?php echo ($m == $mes_filtro) ? 'selected' : ''; ?>>
                        <?php echo $nome_mes; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Venda removida do sistema.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary">Vendas de <?php echo date('m/Y', strtotime($mes_filtro . '-01')); ?></h5>
            <span class="badge bg-secondary"><?php echo count($vendas); ?> Registros</span>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0 text-nowrap">
                <thead class="table-dark">
                    <tr>
                        <th>Data</th>
                        <th>Produto</th>
                        <th class="text-end text-info">Venda</th>
                        <th class="text-end text-danger">Fábrica</th>
                        <th class="text-end text-danger">Frete</th>
                        <th class="text-end text-success">Líquido</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($vendas) == 0): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">Nenhuma venda encontrada neste mês.</td></tr>
                    <?php else: ?>
                        <?php foreach($vendas as $v): ?>
                        <tr>
                            <td><?php echo date('d/m', strtotime($v['data_venda'])); ?></td>
                            <td class="fw-bold text-secondary text-truncate" style="max-width: 150px;" title="<?php echo $v['produto']; ?>">
                                <?php echo $v['produto']; ?>
                            </td>
                            
                            <td class="text-end fw-bold text-primary">
                                R$ <?php echo number_format($v['valor_venda'], 2, ',', '.'); ?>
                            </td>

                            <td class="text-end text-danger bg-danger bg-opacity-10">
                                - <?php echo number_format($v['custo_fabrica'], 2, ',', '.'); ?>
                            </td>

                            <td class="text-end text-danger">
                                - <?php echo number_format($v['valor_frete'], 2, ',', '.'); ?>
                            </td>

                            <td class="text-end fw-bold text-success">
                                R$ <?php echo number_format($v['lucro_liquido'], 2, ',', '.'); ?>
                            </td>

                            <td class="text-center">
                                <a href="vendas.php?excluir_id=<?php echo $v['id']; ?>&mes=<?php echo $mes_filtro; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Apagar venda?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>