<?php
// historico_entradas.php
session_start();
include_once("php/conexao.php");

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Lógica de Filtros
$filtro_texto = isset($_GET['busca']) ? $conn->real_escape_string($_GET['busca']) : '';
$data_inicio = isset($_GET['inicio']) ? $_GET['inicio'] : '';
$data_fim = isset($_GET['fim']) ? $_GET['fim'] : '';

$sql = "SELECT ee.*, p.nome_produto, f.nome as nome_fornecedor, u.usuario as nome_operador 
        FROM estoque_entradas ee
        LEFT JOIN produtos p ON ee.id_produto = p.id
        LEFT JOIN fornecedores f ON ee.id_fornecedor = f.id
        LEFT JOIN usuarios u ON ee.id_usuario = u.id
        WHERE 1=1";

if ($filtro_texto) {
    $sql .= " AND (p.nome_produto LIKE '%$filtro_texto%' OR f.nome LIKE '%$filtro_texto%')";
}
if ($data_inicio && $data_fim) {
    $sql .= " AND ee.data_entrada BETWEEN '$data_inicio 00:00:00' AND '$data_fim 23:59:59'";
}

$sql .= " ORDER BY ee.data_entrada DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Entradas - Mouraria</title>
    <link rel="stylesheet" href="css/estoquee.css">
    <style>
        .container-historico { padding: 20px; max-width: 1200px; margin: 0 auto; }
        .filtros-historico { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-end; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .campo-busca { display: flex; flex-direction: column; gap: 5px; }
        .campo-busca input { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .tabela-historico { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .tabela-historico th { background: #3498db; color: white; padding: 12px; text-align: left; }
        .tabela-historico td { padding: 12px; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .tabela-historico tr:hover { background: #f9f9f9; }
        .badge-user { background: #eee; padding: 3px 8px; border-radius: 10px; font-size: 0.8rem; color: #666; }
    </style>
</head>
<body>

<header class="topo-estoque">
    <h1>📋 Histórico de Entradas</h1>
    <div class="acoes-topo">
        <a class="btn-entrada" href="estoque.php">⬅️ Voltar ao Estoque</a>
    </div>
</header>

<div class="container-historico">
    <form class="filtros-historico" method="GET">
        <div class="campo-busca" style="flex: 2;">
            <label>Produto ou Fornecedor:</label>
            <input type="text" name="busca" value="<?php echo $filtro_texto; ?>" placeholder="Ex: Farinha ou Ambev...">
        </div>
        <div class="campo-busca">
            <label>Início:</label>
            <input type="date" name="inicio" value="<?php echo $data_inicio; ?>">
        </div>
        <div class="campo-busca">
            <label>Fim:</label>
            <input type="date" name="fim" value="<?php echo $data_fim; ?>">
        </div>
        <button type="submit" style="background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold;">Filtrar</button>
        <a href="historico_entradas.php" style="padding: 10px; color: #666; text-decoration: none;">Limpar</a>
    </form>

    <table class="tabela-historico">
        <thead>
            <tr>
                <th>Data/Hora</th>
                <th>Produto</th>
                <th>Quantidade</th>
                <th>Valor Custo (Un)</th>
                <th>Fornecedor</th>
                <th>Operador</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['data_entrada'])); ?></td>
                        <td><strong><?php echo $row['nome_produto']; ?></strong></td>
                        <td><?php echo number_format($row['quantidade'], 3, ',', '.'); ?></td>
                        <td>R$ <?php echo number_format($row['valor_custo'], 2, ',', '.'); ?></td>
                        <td><?php echo $row['nome_fornecedor'] ? $row['nome_fornecedor'] : '<i style="color:gray;">Nenhum</i>'; ?></td>
                        <td><span class="badge-user">👤 <?php echo $row['nome_operador']; ?></span></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding: 30px; color: #999;">Nenhuma entrada encontrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>