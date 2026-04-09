<?php
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");
$id = $_POST['id'];
$nome = $_POST['nome_pagamento'];

$sql = "UPDATE formas_pagamento SET nome_pagamento = '$nome' WHERE id = $id";
if($conn->query($sql)){
    echo "<script>alert('✅ Atualizado!'); window.location.href='../cadastropagamento.php';</script>";
}
$conn->close();
?>