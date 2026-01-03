<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

require 'config.php';

// Busca produtos para o autocomplete
$stmt = $pdo->query("SELECT nome FROM produtos ORDER BY nome ASC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recebe os dados do formulário
    $produto_nome = $_POST['produto_nome'];
    $valor_venda = $_POST['valor_venda'];
    $custo_fabrica = $_POST['custo_fabrica'];
    $valor_frete = $_POST['valor_frete'];
    $data_venda = $_POST['data_venda'];
    $previsao_repasse = $_POST['previsao_repasse']; // Agora vem do formulário, não do cálculo

    $sql = "INSERT INTO vendas (produto, valor_venda, custo_fabrica, valor_frete, data_venda, previsao_repasse) 
            VALUES (:produto, :venda, :custo, :frete, :data_v, :previsao)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'produto' => $produto_nome,
        'venda'   => $valor_venda,
        'custo'   => $custo_fabrica,
        'frete'   => $valor_frete,
        'data_v'  => $data_venda,
        'previsao'=> $previsao_repasse
    ]);

    header("Location: dashboard.php?sucesso=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Venda - Bispo Móveis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light pb-5">

<div class="container mt-3"> <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Lançar Venda</h5>
            <a href="dashboard.php" class="btn btn-sm btn-light text-primary fw-bold">Voltar</a>
        </div>
        <div class="card-body">
            <form method="POST">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Produto</label>
                    <input class="form-control form-control-lg" list="listaProdutos" name="produto_nome" placeholder="Digite para buscar..." required autocomplete="off">
                    <datalist id="listaProdutos">
                        <?php foreach($produtos as $prod): ?>
                            <option value="<?php echo $prod['nome']; ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
                
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label text-muted small">Data da Venda</label>
                        <input type="date" name="data_venda" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label text-danger small fw-bold">Previsão Recebimento</label>
                        <input type="date" name="previsao_repasse" class="form-control border-danger" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small">Valor de Venda (R$)</label>
                    <input type="number" step="0.01" name="valor_venda" id="valor_venda" class="form-control form-control-lg" placeholder="0,00" required>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label text-muted small">Custo Fábrica (R$)</label>
                        <input type="number" step="0.01" name="custo_fabrica" id="custo_fabrica" class="form-control" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label text-muted small">Valor Frete (R$)</label>
                        <input type="number" step="0.01" name="valor_frete" id="valor_frete" class="form-control" value="0" required>
                    </div>
                </div>

                <div class="alert alert-light border text-center mt-2">
                    <small class="text-muted">Lucro Estimado</small><br>
                    <h2 id="resumoLucro" class="mb-0 fw-bold">R$ 0,00</h2>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-success btn-lg">Salvar Venda</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const inputCusto = document.getElementById('custo_fabrica');
    const inputVenda = document.getElementById('valor_venda');
    const inputFrete = document.getElementById('valor_frete');
    const resumo = document.getElementById('resumoLucro');

    function calcular() {
        const venda = parseFloat(inputVenda.value) || 0;
        const custo = parseFloat(inputCusto.value) || 0;
        const frete = parseFloat(inputFrete.value) || 0;

        const lucro = venda - custo - frete;
        
        resumo.innerText = `R$ ${lucro.toLocaleString('pt-br', {minimumFractionDigits: 2})}`;
        
        if(lucro < 0) {
            resumo.className = "mb-0 fw-bold text-danger";
        } else {
            resumo.className = "mb-0 fw-bold text-success";
        }
    }

    inputVenda.addEventListener('input', calcular);
    inputCusto.addEventListener('input', calcular);
    inputFrete.addEventListener('input', calcular);
</script>

</body>
</html>