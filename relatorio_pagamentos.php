<?php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

// Bloqueio de segurança básico
if (!isset($_SESSION['id_usuario'])) { 
    header("Location: index.php"); 
    exit(); 
}

// Captura filtros de data (padrão: hoje)
$data_inicio = $_GET['data_inicio'] ?? date('Y-m-d');
$data_fim = $_GET['data_fim'] ?? date('Y-m-d');

// SQL Corrigido: Busca o método em pagamentos_venda e a data em vendas
$sql_pagamentos = "SELECT pv.metodo_pagamento, SUM(pv.valor_pago) as total_metodo
                   FROM pagamentos_venda pv
                   JOIN vendas v ON pv.id_venda = v.id
                   WHERE DATE(v.data_venda) BETWEEN '$data_inicio' AND '$data_fim'
                   GROUP BY pv.metodo_pagamento
                   ORDER BY total_metodo DESC";

$resultado = $conn->query($sql_pagamentos);

// Verificação de erro para evitar o Fatal Error
if (!$resultado) {
    die("Erro na consulta SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Vendas por Pagamento - Mouraria</title>
    <link rel="stylesheet" href="css/cadastroproduto.css"> <style>
        .filtros { background: #f4f4f4; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-end; }
        .filtros label { font-size: 0.8rem; color: #666; display: block; }
        .btn-filtrar { background: #8e44ad; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        .barra-progresso-bg { background: #eee; width: 100%; height: 10px; border-radius: 5px; margin-top: 5px; }
        .barra-progresso-fill { background: #8e44ad; height: 10px; border-radius: 5px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="container" style="max-width: 900px;"> <header>
            <h2>💳 Vendas por Forma de Pagamento</h2>
            <a href="relatorio_vendas.php" class="btn-voltar" style="text-decoration:none;">⬅️ Voltar</a>
        </header>

        <form method="GET" class="filtros no-print">
            <div>
                <label>Data Início:</label>
                <input type="date" name="data_inicio" value="<?php echo $data_inicio; ?>">
            </div>
            <div>
                <label>Data Fim:</label>
                <input type="date" name="data_fim" value="<?php echo $data_fim; ?>">
            </div>
            <button type="submit" class="btn-filtrar">Filtrar 🔍</button>
        </form>

        <div class="sessao-maior">
            <h3>Resumo Financeiro (<?php echo date('d/m/Y', strtotime($data_inicio)) . " - " . date('d/m/Y', strtotime($data_fim)); ?>)</h3>
            <table>
                <thead>
                    <tr>
                        <th>Método de Pagamento</th>
                        <th>Total Recebido</th>
                        <th>Representação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_geral = 0;
                    $dados = [];
                    
                    // Armazena os dados e calcula o total geral para as porcentagens
                    while($row = $resultado->fetch_assoc()){
                        $dados[] = $row;
                        $total_geral += $row['total_metodo'];
                    }

                    if (empty($dados)) {
                        echo "<tr><td colspan='3' style='text-align:center;'>Nenhuma venda encontrada no período.</td></tr>";
                    }

                    foreach($dados as $p): 
                        $porcentagem = ($total_geral > 0) ? ($p['total_metodo'] / $total_geral) * 100 : 0;
                    ?>
                    <tr>
                        <td><strong><?php echo $p['metodo_pagamento']; ?></strong></td>
                        <td>R$ <?php echo number_format($p['total_metodo'], 2, ',', '.'); ?></td>
                        <td>
                            <div class="barra-progresso-bg">
                                <div class="barra-progresso-fill" style="width: <?php echo $porcentagem; ?>%;"></div>
                            </div>
                            <small><?php echo number_format($porcentagem, 1); ?>%</small>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="background: #27ae60; color: white; font-size: 1.2rem; font-weight: bold;">
                        <td style="text-align: right; padding: 15px;">TOTAL ACUMULADO:</td>
                        <td colspan="2" style="padding: 15px;">R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="margin-top: 20px; text-align: right;" class="no-print">
            <button onclick="window.print()" class="btn-filtrar" style="background: #2c3e50;">🖨️ Imprimir PDF</button>
        </div>
    </div>
</body>
</html>