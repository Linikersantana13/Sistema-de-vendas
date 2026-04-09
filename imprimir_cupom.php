<?php
// imprimir_cupom.php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

if (!isset($_GET['id'])) { die("ID da venda não fornecido."); }
$id_venda = intval($_GET['id']);

$sql_venda = "SELECT * FROM vendas WHERE id = $id_venda";
$res_venda = $conn->query($sql_venda);
if (!$res_venda || $res_venda->num_rows === 0) { die("Venda não encontrada."); }
$venda = $res_venda->fetch_assoc();

$sql_itens = "SELECT iv.*, p.nome_produto, p.unidade_medida FROM itens_venda iv JOIN produtos p ON iv.id_produto = p.id WHERE iv.id_venda = $id_venda";
$res_itens = $conn->query($sql_itens);

$sql_pag = "SELECT * FROM pagamentos_venda WHERE id_venda = $id_venda";
$res_pag = $conn->query($sql_pag);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cupom #<?php echo $id_venda; ?></title>
    <style>
        /* CONFIGURAÇÃO PARA IMPRESSÃO TÉRMICA */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: "Arial Black", Gadget, sans-serif; /* Fonte mais grossa para térmica */
            width: 280px; 
            padding: 5px;
            color: #000;
        }

        .centralizado { text-align: center; margin-bottom: 5px; }
        
        /* Cabeçalho Maior */
        .loja-nome { font-size: 14px; font-weight: 900; line-height: 1.2; }
        .cupom-titulo { font-size: 12px; margin-top: 5px; }

        .linha { border-bottom: 2px dashed #000; margin: 8px 0; }

        /* Tabela de Itens */
        .tabela { width: 100%; font-size: 12px; border-collapse: collapse; }
        .tabela th { font-size: 10px; border-bottom: 1px solid #000; padding-bottom: 3px; }
        .tabela td { padding: 5px 0; font-weight: bold; }

        /* DESTAQUE TOTAL - BEM GRANDE */
        .secao-total { 
            margin: 10px 0; 
            padding: 5px 0;
            border: 2px solid #000;
            text-align: center;
        }
        .total-label { font-size: 18px; font-weight: normal; }
        .total-valor { font-size: 22px; font-weight: 900; display: block; }

        /* Pagamentos e Rodapé */
        .pagamentos { font-size: 12px; font-weight: bold; line-height: 1.5; }
        .rodape { font-size: 10px; font-weight: bold; margin-top: 15px; line-height: 1.4; }

        .no-print { 
            background: #eee; 
            padding: 20px; 
            text-align: center; 
            border-top: 1px solid #ccc;
            margin-top: 30px;
        }
        button { 
            padding: 15px 30px; 
            font-size: 18px; 
            font-weight: bold; 
            background: #27ae60; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer;
        }

        /* AJUSTES FINAIS DE IMPRESSÃO */
        @media print { 
            .no-print { display: none; } 
            body { width: 280px; padding: 0; margin: 0; }
            @page { margin: 0; } 
        }
    </style>
</head>
<body>

<div class="centralizado">
    <span class="loja-nome">PASTEL E CANA<br>MOURARIA</span><br>
    <span class="cupom-titulo">** CUPOM NÃO FISCAL **</span><br>
    Data: <?php echo date('d/m/Y H:i', strtotime($venda['data_venda'])); ?>
</div>

<div class="linha"></div>
<div class="centralizado" style="font-size: 16px;"><strong>VENDA: #<?php echo $id_venda; ?></strong></div>
<div class="linha"></div>

<table class="tabela">
    <thead>
        <tr>
            <th align="left">ITEM</th>
            <th align="center">QTD</th>
            <th align="right">TOTAL</th>
        </tr>
    </thead>
    <tbody>
        <?php while($i = $res_itens->fetch_assoc()): ?>
        <tr>
            <td style="font-size: 16px;"><?php echo strtoupper(substr($i['nome_produto'], 0, 15)); ?></td>
            <td align="center" style="font-size: 16px;">
                <?php echo ($i['unidade_medida'] == 'KG') ? number_format($i['quantidade'], 3, ',', '.') : intval($i['quantidade']); ?>
            </td>
            <td align="right" style="font-size: 16px;"><?php echo number_format($i['subtotal'], 2, ',', '.'); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<div class="linha"></div>

<div class="secao-total">
    <span class="total-label">TOTAL:</span>
    <span class="total-valor">R$ <?php echo number_format($venda['total_venda'], 2, ',', '.'); ?></span>
</div>

<div class="linha" style="border-bottom-style: solid;"></div>

<div class="pagamentos">
    <strong>FORMA DE PAGAMENTO:</strong><br>
    <?php while($p = $res_pag->fetch_assoc()): ?>
        <div style="display: flex; justify-content: space-between;">
            <span><?php echo strtoupper($p['metodo_pagamento']); ?>:</span>
            <span>R$ <?php echo number_format($p['valor_pago'], 2, ',', '.'); ?></span>
        </div>
    <?php endwhile; ?>
</div>

<div class="linha"></div>

<div class="centralizado rodape">
    Obrigado pela preferência!<br>
    *** VOLTE SEMPRE ***
</div>

<div class="no-print">
    <button onclick="window.print()">🖨️ IMPRIMIR AGORA</button>
    <button onclick="window.location.href='balcao.php'" style="background: #7f8c8d; margin-left: 10px;">⬅️ VOLTAR AO BALCÃO</button>
</div>



<script>
    window.onload = function() {
        // Tenta abrir a caixa de impressão automaticamente
        setTimeout(function() {
            window.print();
        }, 500);
    };
</script>

</body>
</html>