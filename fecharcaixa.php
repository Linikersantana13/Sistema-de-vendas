<?php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }

// 1. Buscar o caixa aberto atual
$res_caixa = $conn->query("SELECT * FROM caixas WHERE status = 'Aberto' LIMIT 1");
$caixa = $res_caixa->fetch_assoc();

if (!$caixa) {
    echo "<script>alert('Não existe nenhum caixa aberto no momento!'); window.location.href='balcao.php';</script>";
    exit();
}

$id_caixa = $caixa['id'];

// 2. Somar vendas por forma de pagamento para conferência
$sql_resumo = "SELECT metodo_pagamento, SUM(valor_pago) as total_metodo 
               FROM pagamentos_venda pv
               JOIN vendas v ON pv.id_venda = v.id
               WHERE v.id_caixa = $id_caixa
               GROUP BY metodo_pagamento";
$resumo = $conn->query($sql_resumo);

$total_geral_vendas = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Fechar Caixa - Mouraria</title>
    <link rel="stylesheet" href="css/cadastroproduto.css">
    <style>
        .resumo-caixa { background: #f9f9f9; padding: 20px; border-radius: 10px; margin-top: 20px; }
        .linha-resumo { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #ddd; font-size: 1.1rem; }
        .total-destaque { font-size: 1.5rem; color: #8e44ad; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h2>🚩 Fechamento de Turno</h2>
            <a href="balcao.php" class="btn-voltar">⬅️ Voltar</a>
        </header>

        <div class="resumo-caixa">
            <p><strong>Abertura:</strong> <?php echo date('d/m/Y H:i', strtotime($caixa['data_abertura'])); ?></p>
            <p><strong>Fundo de Troco:</strong> R$ <?php echo number_format($caixa['valor_abertura'], 2, ',', '.'); ?></p>
            <hr>
            
            <h3>Resumo de Vendas:</h3>
            <?php while($row = $resumo->fetch_assoc()): 
                $total_geral_vendas += $row['total_metodo'];
            ?>
                <div class="linha-resumo">
                    <span><?php echo $row['metodo_pagamento']; ?>:</span>
                    <span>R$ <?php echo number_format($row['total_metodo'], 2, ',', '.'); ?></span>
                </div>
            <?php endwhile; ?>

            <div class="linha-resumo total-destaque">
                <span>TOTAL EM VENDAS:</span>
                <span>R$ <?php echo number_format($total_geral_vendas, 2, ',', '.'); ?></span>
            </div>
            
            <div class="linha-resumo total-destaque" style="color:#27ae60;">
                <span>TOTAL EM CAIXA (Vendas + Troco):</span>
                <span>R$ <?php echo number_format($total_geral_vendas + $caixa['valor_abertura'], 2, ',', '.'); ?></span>
            </div>
        </div>

        <form action="php/processarfechamento.php" method="POST" style="margin-top:30px;">
            <input type="hidden" name="id_caixa" value="<?php echo $id_caixa; ?>">
            <input type="hidden" name="total_sistema" value="<?php echo ($total_geral_vendas + $caixa['valor_abertura']); ?>">
            
            <label><strong>Valor Físico Contado na Gaveta (R$):</strong></label>
            <input type="number" step="0.01" name="valor_fechamento" placeholder="Quanto tem em dinheiro/tickets?" required style="width:100%; padding:15px; font-size:1.2rem; margin:10px 0;">
            
            <button type="submit" class="btn-salvar" style="width:100%; background:#e74c3c; padding:20px; font-size:1.2rem;">
                Encerrar Expediente e Fechar Caixa 🔒
            </button>
        </form>
    </div>
</body>
</html>