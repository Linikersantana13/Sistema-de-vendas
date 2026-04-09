<?php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");
// Segurança: Apenas logados
if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Formas de Pagamento - Mouraria 🍦</title>
    <link rel="stylesheet" href="css/cadastroproduto.css"> </head>
<body>
    <div class="container">
        <header>
            <h2>💳 Gestão de Pagamentos</h2>
            <a href="ajustes.php" class="btn-voltar">⬅️ Voltar</a>
        </header>

        <section class="sessao-menor">
            <h3>🆕 Nova Modalidade</h3>
            <form action="php/salvarpagamento.php" method="POST" style="display:flex; gap:10px;">
                <input type="text" name="nome_pagamento" placeholder="Ex: Ticket Refeição, Pix Empresa" required style="flex:3;">
                <button type="submit" class="btn-salvar" style="flex:1;">Cadastrar ➕</button>
            </form>
        </section>

        <hr>

        <section>
            <h3>Formas Ativas</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nome da Forma</th>
                        <th style="text-align:right">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM formas_pagamento ORDER BY nome_pagamento ASC");
                    while($f = $res->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $f['nome_pagamento']; ?></td>
                        <td style="text-align:right">
                            <a href="editarpagamento.php?id=<?php echo $f['id']; ?>" style="text-decoration:none;">✏️</a>
                            <a href="php/excluirpagamento.php?id=<?php echo $f['id']; ?>" 
                               onclick="return confirm('Deseja excluir esta forma de pagamento?')" 
                               style="text-decoration:none; margin-left:15px;">🗑️</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>