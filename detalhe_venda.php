<?php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");
$id_venda = $_GET['id'];

$sql_itens = "SELECT iv.*, p.nome_produto, p.unidade_medida 
              FROM itens_venda iv 
              JOIN produtos p ON iv.id_produto = p.id 
              WHERE iv.id_venda = $id_venda";
$res_itens = $conn->query($sql_itens);
?>

<div class="container">
    <h3>📦 Itens da Venda #<?php echo $id_venda; ?></h3>
    <table border="1" style="width:100%; border-collapse: collapse; margin-top:10px;">
        <tr style="background:#f4f4f4;">
            <th>Produto</th>
            <th>Qtd</th>
            <th>Unitário</th>
            <th>Subtotal</th>
        </tr>
        <?php while($i = $res_itens->fetch_assoc()): ?>
        <tr>
            <td><?php echo $i['nome_produto']; ?></td>
            <td><?php echo ($i['unidade_medida'] == 'KG') ? number_format($i['quantidade'], 3, ',', '.') . 'kg' : $i['quantidade'] . 'un'; ?></td>
            <td>R$ <?php echo number_format($i['valor_unitario'], 2, ',', '.'); ?></td>
            <td>R$ <?php echo number_format($i['subtotal'], 2, ',', '.'); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <button onclick="window.history.back()">Voltar</button>
</div>