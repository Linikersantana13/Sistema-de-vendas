<?php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");
if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }

// Captura filtros (padrão: data de hoje)
$data_inicio = $_GET['data_inicio'] ?? date('Y-m-d');
$data_fim = $_GET['data_fim'] ?? date('Y-m-d');
$filtro_pagamento = $_GET['metodo'] ?? '';

// Monta a Query SQL
$sql = "SELECT v.id, v.data_venda, v.total_venda, 
               GROUP_CONCAT(CONCAT(pv.metodo_pagamento, ': R$ ', pv.valor_pago) SEPARATOR ' | ') as detalhes_pagamento
        FROM vendas v
        JOIN pagamentos_venda pv ON v.id = pv.id_venda
        WHERE DATE(v.data_venda) BETWEEN '$data_inicio' AND '$data_fim'";

if (!empty($filtro_pagamento)) {
    $sql .= " AND v.id IN (SELECT id_venda FROM pagamentos_venda WHERE metodo_pagamento = '$filtro_pagamento')";
}

$sql .= " GROUP BY v.id ORDER BY v.data_venda DESC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Vendas - Mouraria</title>
    <link rel="stylesheet" href="css/cadastroproduto.css">
    <style>
        .filtros { background: #f4f4f4; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-end; }
        .filtros label { font-size: 0.8rem; color: #666; display: block; }
        .btn-filtrar { background: #8e44ad; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 1100px;">
        <header>
            <h2>📊 Relatório de Vendas</h2>
            <a href="ajustes.php" class="btn-voltar">⬅️ Voltar</a>
        </header>

        <form method="GET" class="filtros">
            <div>
                <label>Data Início:</label>
                <input type="date" name="data_inicio" value="<?php echo $data_inicio; ?>">
            </div>
            <div>
                <label>Data Fim:</label>
                <input type="date" name="data_fim" value="<?php echo $data_fim; ?>">
            </div>
            <div>
                <label>Forma de Pagamento:</label>
                <select name="metodo">
                    <option value="">Todas</option>
                    <?php
                    $metodos = $conn->query("SELECT * FROM formas_pagamento");
                    while($m = $metodos->fetch_assoc()) {
                        $selected = ($filtro_pagamento == $m['nome_pagamento']) ? 'selected' : '';
                        echo "<option value='{$m['nome_pagamento']}' $selected>{$m['nome_pagamento']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn-filtrar">Filtrar 🔍</button>
            
            <a  
                style="     
                    
                  text-decoration: none; /* Remove o sublinhado padrão */
                  font-weight: bold; /* Deixa o texto em negrito */
                  transition: color 0.3s ease;
                  background-color: green;
                  padding: 8px;
                  border-radius: 5px;
                  color: white;


                        "  
                href="relatorio_pagamentos.php" class="btn-voltar">💳 Por Pagamento🔍 </a> 
            


        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data/Hora</th>
                    <th>Pagamentos</th>
                    <th>Total</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $faturamento_total = 0;
                while($v = $resultado->fetch_assoc()): 
                    $faturamento_total += $v['total_venda'];
                ?>
                <tr>
                    <td>#<?php echo $v['id']; ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($v['data_venda'])); ?></td>
                    <td style="font-size: 0.85rem; color: #555;"><?php echo $v['detalhes_pagamento']; ?></td>
                    <td><strong>R$ <?php echo number_format($v['total_venda'], 2, ',', '.'); ?></strong></td>
                    <td><a href="detalhe_venda.php?id=<?php echo $v['id']; ?>" title="Ver Itens">👁️</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr style="background: #eee; font-size: 1.2rem; font-weight: bold;">
                    <td colspan="3" style="text-align: right;">FATURAMENTO NO PERÍODO:</td>
                    <td colspan="2">R$ <?php echo number_format($faturamento_total, 2, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>

        <hr style="margin: 40px 0;">

<div class="sessao-ranking no-print">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h3>🏆 Ranking de Produtos Mais Vendidos</h3>
        <div>
            <button onclick="window.print()" class="btn-filtrar" style="background: #2c3e50;">🖨️ Imprimir A4</button>
            <button onclick="imprimirTermica()" class="btn-filtrar" style="background: #e67e22;">🔥 Impressora Térmica</button>
        </div>
    </div>
    
    <table style="margin-top: 15px;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th>Posição</th>
                <th>Produto</th>
                <th>Quantidade Total Vendida</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query para o Ranking baseada no filtro de data selecionado
            $sql_ranking = "SELECT p.nome_produto, p.unidade_medida, SUM(iv.quantidade) as total_qtd
                            FROM itens_venda iv
                            JOIN produtos p ON iv.id_produto = p.id
                            JOIN vendas v ON iv.id_venda = v.id
                            WHERE DATE(v.data_venda) BETWEEN '$data_inicio' AND '$data_fim'
                            GROUP BY iv.id_produto
                            ORDER BY total_qtd DESC";
            $res_ranking = $conn->query($sql_ranking);
            $pos = 1;
            
            while($rank = $res_ranking->fetch_assoc()):
                $un = ($rank['unidade_medida'] == 'KG') ? 'kg' : 'un';
            ?>
            <tr>
                <td><?php echo $pos++; ?>º</td>
                <td><strong><?php echo $rank['nome_produto']; ?></strong></td>
                <td><?php echo number_format($rank['total_qtd'], ($un == 'kg' ? 3 : 0), ',', '.') . ' ' . $un; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
function imprimirTermica() {
    // Adiciona uma classe ao body para o CSS identificar que é impressão estreita
    document.body.classList.add('modo-termico');
    window.print();
    // Remove após imprimir para não estragar a visualização na tela
    setTimeout(() => { document.body.classList.remove('modo-termico'); }, 1000);
}
</script>
    </div>
</body>
</html>