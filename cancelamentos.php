<?php
session_start();
include_once("php/verificar_licenca.php");
// Bloqueio de nível de acesso direto no PHP
if (!isset($_SESSION['id_usuario']) || ($_SESSION['nivel'] !== 'Gerente' && $_SESSION['nivel'] !== 'ADMIN')) { 
    echo "<script>alert('Acesso restrito a Gerentes!'); window.location.href='balcao.php';</script>";
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Auditoria de Cancelamentos - Mouraria</title>
    <link rel="stylesheet" href="css/cancelamentos.css">
</head>
<body>
    <header class="topo-auditoria">
        <div>🚫 Log de Cancelamentos (Estornos)</div>
        <a href="historico_vendas.php" class="btn-voltar">⬅️ Voltar ao Histórico</a>

        <button onclick="window.print()" style="background: #ffffff; color: #c0392b; border: none; padding: 8px 15px; border-radius: 5px; font-weight: bold; cursor: pointer; margin-left: 10px;">
    🖨️ Imprimir Relatório
</button>
    </header>





    <div class="container">
        <table class="tabela-auditoria">
            <thead>
                <tr>
                    <th>ID Venda</th>
                    <th>Data/Hora Original</th>
                    <th>Usuário</th>
                    <th>Produtos Estornados</th>
                    <th>Valor do Estorno</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="corpo-cancelamentos">
                </tbody>
        </table>
    </div>

    <script src="js/pdv/cancelamentos_log.js"></script>
</body>
</html>
