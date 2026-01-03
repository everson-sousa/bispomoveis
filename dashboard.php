<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

require 'config.php';

$mes_atual = date('m');
$ano_atual = date('Y');

// --- INTELIGÊNCIA FINANCEIRA ---
// 1. FRETE: Somamos de TODAS as vendas (pendentes ou pagas), pois ele paga na saída.
// 2. CAIXA (REAL): Apenas vendas com status 'recebido'.
// 3. PREVISÃO: Apenas vendas com status 'pendente'.

$sql_totais = "SELECT 
    -- Gasto Real Imediato (Fretes)
    SUM(valor_frete) as total_frete_pago,

    -- Dinheiro Real (Já compensado)
    SUM(CASE WHEN status_recebimento = 'recebido' THEN valor_venda ELSE 0 END) as entradas_brutas,
    SUM(CASE WHEN status_recebimento = 'recebido' THEN (valor_venda - custo_fabrica - valor_frete) ELSE 0 END) as lucro_em_caixa,

    -- Dinheiro Virtual (Aguardando Repasse)
    SUM(CASE WHEN status_recebimento = 'pendente' THEN valor_venda ELSE 0 END) as pendente_bruto,
    SUM(CASE WHEN status_recebimento = 'pendente' THEN (valor_venda - custo_fabrica - valor_frete) ELSE 0 END) as lucro_futuro

    FROM vendas 
    WHERE MONTH(data_venda) = :mes AND YEAR(data_venda) = :ano";

$stmt = $pdo->prepare($sql_totais);
$stmt->execute(['mes' => $mes_atual, 'ano' => $ano_atual]);
$totais = $stmt->fetch(PDO::FETCH_ASSOC);

// Tratamento para evitar erro se for nulo (zero vendas)
$frete_pago = $totais['total_frete_pago'] ?? 0;
$entradas = $totais['entradas_brutas'] ?? 0;
$lucro_real = $totais['lucro_em_caixa'] ?? 0;
$pendente = $totais['pendente_bruto'] ?? 0;
$lucro_futuro = $totais['lucro_futuro'] ?? 0;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Financeiro - Bispo Móveis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-resumo { margin-bottom: 1rem; }
        .text-pendente { color: #fd7e14; } /* Laranja para indicar espera */
        .bg-pendente { background-color: #fffbf2; }
    </style>
</head>
<body class="bg-light pb-5">

<nav class="navbar navbar-dark bg-dark mb-4 sticky-top shadow-sm">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand mb-0 h1">Bispo Móveis</span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
    </div>
</nav>

<div class="container">
    
    <div class="row align-items-center mb-4">
        <div class="col-12 col-md-8 text-center text-md-start">
            <h4 class="text-muted">Fluxo de <?php echo date('M/Y'); ?></h4>
        </div>
        <div class="col-12 col-md-5 mt-2 mt-md-0 d-flex gap-2 justify-content-end">
    <a href="vendas.php" class="btn btn-outline-secondary shadow-sm flex-fill">
        <i class="bi bi-list-ul"></i> Ver Lista
    </a>
    
    <a href="nova_venda.php" class="btn btn-primary shadow-sm flex-fill">
        + Nova Venda
    </a>
        </div>
    </div>

    <h6 class="text-uppercase text-muted border-bottom pb-2 mb-3">Caixa Real (Consolidado)</h6>
    <div class="row mb-2">
        <div class="col-12 col-md-4 card-resumo">
            <div class="card border-danger shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title text-danger small text-uppercase fw-bold">Total Fretes Pagos</h6>
                    <h3 class="fw-bold text-danger">R$ <?php echo number_format($frete_pago, 2, ',', '.'); ?></h3>
                    <small class="text-muted">Saída Imediata (Todos)</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 card-resumo">
            <div class="card border-success shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title text-success small text-uppercase fw-bold">Lucro em Caixa</h6>
                    <h3 class="fw-bold text-success">R$ <?php echo number_format($lucro_real, 2, ',', '.'); ?></h3>
                    <small class="text-muted">Líquido Disponível</small>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 card-resumo">
            <div class="card border-secondary shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title text-secondary small text-uppercase">Entradas Brutas</h6>
                    <h4 class="fw-bold text-secondary">R$ <?php echo number_format($entradas, 2, ',', '.'); ?></h4>
                    <small class="text-muted">Vendas Compensadas</small>
                </div>
            </div>
        </div>
    </div>

    <h6 class="text-uppercase text-muted border-bottom pb-2 mb-3 mt-4">Previsão (A Receber da Plataforma)</h6>
    <div class="row mb-4">
        <div class="col-6 card-resumo">
            <div class="card border-warning shadow-sm h-100 bg-pendente">
                <div class="card-body">
                    <h6 class="card-title text-pendente small text-uppercase fw-bold">Lucro Futuro</h6>
                    <h4 class="fw-bold text-pendente">R$ <?php echo number_format($lucro_futuro, 2, ',', '.'); ?></h4>
                    <small class="text-muted">Aguardando Baixa</small>
                </div>
            </div>
        </div>
        <div class="col-6 card-resumo">
            <div class="card border-warning shadow-sm h-100 bg-pendente">
                <div class="card-body">
                    <h6 class="card-title text-pendente small text-uppercase">Vendas Pendentes</h6>
                    <h4 class="fw-bold text-pendente">R$ <?php echo number_format($pendente, 2, ',', '.'); ?></h4>
                    <small class="text-muted">Valor Bruto Travado</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-3 border-primary">
        <div class="card-body d-flex justify-content-between align-items-center bg-primary bg-opacity-10">
            <div>
                <strong class="text-primary d-block">Tem dinheiro entrando?</strong>
                <small class="text-muted">Confira as datas e dê baixa nos repasses.</small>
            </div>
            <a href="recebimentos.php" class="btn btn-primary">Ir para Recebimentos</a>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white py-3">
            <strong class="text-dark">Próximos Vencimentos</strong>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-nowrap">
                <thead class="table-light">
                    <tr>
                        <th>Data</th>
                        <th>Produto</th>
                        <th>Valor Liq.</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_repasses = "SELECT previsao_repasse, produto, (valor_venda - custo_fabrica - valor_frete) as liq 
                                    FROM vendas 
                                    WHERE status_recebimento = 'pendente' 
                                    ORDER BY previsao_repasse ASC LIMIT 5";
                    $repasses = $pdo->query($sql_repasses);
                    
                    if($repasses->rowCount() > 0):
                        while($row = $repasses->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo date('d/m', strtotime($row['previsao_repasse'])); ?></td>
                            <td class="fw-bold text-secondary text-truncate" style="max-width: 150px;"><?php echo $row['produto']; ?></td>
                            <td>R$ <?php echo number_format($row['liq'], 2, ',', '.'); ?></td>
                            <td><span class="badge bg-warning text-dark rounded-pill">Aguardando</span></td>
                        </tr>
                        <?php endwhile; 
                    else: ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Nada pendente.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>