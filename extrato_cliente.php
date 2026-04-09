<?php
// extrato_cliente.php
include_once("php/conexao.php");

$id_cliente = $_GET['id'] ?? null;
if (!$id_cliente) { header("Location: lista_fiados.php"); exit(); }

// Busca dados do cliente
$resCliente = $conn->query("SELECT * FROM clientes WHERE id = $id_cliente");
$cliente = $resCliente->fetch_assoc();

/**
 * LÓGICA DE PAGAMENTO: Se clicar no botão pagar, atualiza o status no banco
 */
if (isset($_GET['pagar_id'])) {
    $id_conta = $_GET['pagar_id'];
    $data_hoje = date('Y-m-d H:i:s');
    $conn->query("UPDATE contas_cliente SET status = 'Pago', data_pagamento = '$data_hoje' WHERE id = $id_conta");
    header("Location: extrato_cliente.php?id=$id_cliente"); // Recarrega
}

// Busca todas as contas (Pendentes primeiro)
$contas = $conn->query("SELECT * FROM contas_cliente WHERE id_cliente = $id_cliente ORDER BY status DESC, data_lancamento DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Extrato Detalhado - <?php echo $cliente['nome']; ?></title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: white; max-width: 800px; margin: auto; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #2c3e50; }
        .btn-voltar { color: #3498db; text-decoration: none; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .status-pendente { color: #e74c3c; font-weight: bold; background: #fdeaea; padding: 5px; border-radius: 4px; }
        .status-pago { color: #27ae60; font-weight: bold; background: #eaffea; padding: 5px; border-radius: 4px; }
        .btn-pagar { background: #27ae60; color: white; text-decoration: none; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container">
    <a href="lista_fiados.php" class="btn-voltar">⬅ Voltar para a lista</a>
    
    <h2>Histórico de: <?php echo $cliente['nome']; ?></h2>
    <p>📱 Telefone: <?php echo $cliente['telefone'] ?: 'Não informado'; ?></p>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Valor</th>
                <th>Status</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $contas->fetch_assoc()): ?>
            <tr>
                <td><?php echo date('d/m/Y H:i', strtotime($row['data_lancamento'])); ?></td>
                <td><strong>R$ <?php echo number_format($row['valor_total'], 2, ',', '.'); ?></strong></td>
                <td>
                    <span class="<?php echo $row['status'] == 'Pendente' ? 'status-pendente' : 'status-pago'; ?>">
                        <?php echo strtoupper($row['status']); ?>
                    </span>
                </td>
                <td>
                    <?php if($row['status'] == 'Pendente'): ?>
                        <a href="extrato_cliente.php?id=<?php echo $id_cliente; ?>&pagar_id=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Confirmar recebimento desta conta?')" 
                           class="btn-pagar">Marcar como Pago ✅</a>
                    <?php else: ?>
                        <small style="color:#999">Pago em <?php echo date('d/m/Y', strtotime($row['data_pagamento'])); ?></small>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>