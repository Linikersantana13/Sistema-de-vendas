<?php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

if (!isset($_SESSION['id_usuario'])) { exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Produtos - Mouraria</title>
    <link rel="stylesheet" href="css/relatorio_print.css">
</head>
<body>
    <div class="no-print botoes-comando">
        <button onclick="window.close()" class="btn-cancelar">❌ Fechar</button>
        <button onclick="escolherImpressao('A4')" class="btn-imprimir">📄 Imprimir A4</button>
        <button onclick="escolherImpressao('Termica')" class="btn-imprimir">🧾 Impressora Térmica</button>
    </div>

    <div id="folha-impressao" class="folha-a4">
        <header class="header-relatorio">
            <h1>Pastel e Cana Mouraria 🍦</h1>
            <p>Relatório Geral de Produtos - <?php echo date('d/m/Y H:i'); ?></p>
        </header>

        <?php
        $res_cat = $conn->query("SELECT * FROM categorias ORDER BY nome_categoria ASC");
        while($cat = $res_cat->fetch_assoc()):
            $cat_id = $cat['id'];
            $res_p = $conn->query("SELECT * FROM produtos WHERE id_categoria = $cat_id");
            if($res_p->num_rows > 0):
        ?>
            <h2 class="cat-titulo"><?php echo $cat['nome_categoria']; ?></h2>
            <table class="tabela-relatorio">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="text-align:right">Preço</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = $res_p->fetch_assoc()): ?>
                    <tr>
    <td><?php echo $p['nome_produto']; ?></td>
    <td class="preco-celula">R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?></td>
</tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; endwhile; ?>
    </div>

    <script>
    function escolherImpressao(tipo) {
        const folha = document.getElementById('folha-impressao');
        if(tipo === 'Termica') {
            folha.classList.remove('folha-a4');
            folha.classList.add('folha-termica');
        } else {
            folha.classList.remove('folha-termica');
            folha.classList.add('folha-a4');
        }
        window.print();
    }
    </script>
</body>
</html>