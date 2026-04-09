<?php
// lista_fiados.php
session_start();
include_once("php/conexao.php");

// Proteção simples de sessão
if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }

/**
 * BUSCA: Seleciona clientes e soma apenas o que está 'Pendente'
 * Agrupa por cliente para mostrar o total devedor de cada um.
 */
$query = "
    SELECT 
        c.id, 
        c.nome, 
        c.telefone, 
        SUM(cc.valor_total) as total_debito,
        COUNT(cc.id) as qtd_contas
    FROM clientes c
    INNER JOIN contas_cliente cc ON c.id = cc.id_cliente
    WHERE cc.status = 'Pendente'
    GROUP BY c.id
    ORDER BY total_debito DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Fiados - Mouraria</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #34495e; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f9f9f9; }
        .btn-ver { background: #3498db; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 0.9rem; font-weight: bold; }
        .btn-voltar { display: inline-block; margin-bottom: 20px; color: #7f8c8d; text-decoration: none; font-weight: bold; }
        .valor-total { color: #e74c3c; font-weight: bold; font-size: 1.1rem; }
        .badge { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 10px; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container">
    <a href="balcao.php" class="btn-voltar">⬅ Voltar ao Balcão</a>
    
    <h2>📋 Clientes Devedores (Carteira)</h2>

    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Telefone</th>
                <th>Contas Abertas</th>
                <th>Dívida Total</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo $row['nome']; ?></strong></td>
                    <td><?php echo $row['telefone'] ?: '---'; ?></td>
                    <td><span class="badge"><?php echo $row['qtd_contas']; ?> contas</span></td>
                    <td class="valor-total">R$ <?php echo number_format($row['total_debito'], 2, ',', '.'); ?></td>
                    <td>
                        <a href="extrato_cliente.php?id=<?php echo $row['id']; ?>" class="btn-ver">Ver Detalhes / Pagar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 50px; color: #999;">🎉 Nenhum cliente pendente no momento!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>