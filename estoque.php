<?php
// estoque.php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

// Proteção simples de acesso
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Estoque - Mouraria</title>
    <link rel="stylesheet" href="css/estoquee.css">
</head>
<body>

<header class="topo-estoque">
    <h1>📦 Controle de Estoque</h1>
    




    <div class="acoes-topo">
        <a href="historico_entradas.php" class="btn-historico" style="background-color: #3498db; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
        📋 Histórico de Entradas
    </a>
    
        <button class="btn-zerar" onclick="reiniciarestoque()" style="background-color: #e74c3c; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; font-weight: bold;">
    🗑️ Zerar Estoque
        </button>
        
        <button class="btn-novo" onclick="abrirModal('modalFornecedor')">➕ Novo Fornecedor</button>
    
        <button class="btn-entrada" onclick="prepararModalEntrada()">📥 Nova Entrada</button>

        <a class="btn-entrada" href="ajustes.php">⬅️ Voltar</a>


    <a href="balcao.php" class="btn-voltar">Sair</a>
</div>
</header>

<main class="container-estoque">
    <section class="filtros-estoque">
    <select class="selectes" id="filtroCategoria" onchange="carregarTabelaEstoque()">
        <option value="">Todas as Categorias</option>
        <?php
        $cats = $conn->query("SELECT * FROM categorias");
        while($c = $cats->fetch_assoc()) {
            echo "<option value='{$c['id']}'>{$c['nome_categoria']}</option>";
        }
        ?>
    </select>

    <input class="selectes" type="text" id="filtroProduto" placeholder="Pesquisar produto..." onkeyup="carregarTabelaEstoque()">
    
    <button onclick="carregarTabelaEstoque()">Atualizar</button>
</section>

    <section class="tabela-container">
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Custo Unit.</th>
                    <th>Custo Total</th>
                    <th>Estoque Atual</th>
                    <th>Qtd. Vendida</th>
                    <th>Total Vendido</th>
                    <th>Saldo</th>
                </tr>
            </thead>
            <tbody id="corpoTabelaEstoque">
                </tbody>
        </table>
    </section>
</main>

<div id="modalFornecedor" class="modal-overlay">
    <div class="modal-conteudo">
        <h2>Novo Fornecedor</h2>
        <form id="formFornecedor">
            <div class="grid-form">
                <input type="text" name="nome" placeholder="Nome (Obrigatório)" required>
                <input type="text" name="razao_social" placeholder="Razão Social">
                <input type="text" name="cnpj" placeholder="CNPJ">
                <input type="text" name="telefone" placeholder="Telefone">
                <input type="text" name="endereco" placeholder="Endereço">
                <input type="text" name="numero" placeholder="Nº">
                <input type="text" name="bairro" placeholder="Bairro">
                <input type="text" name="cidade_uf" placeholder="Cidade-UF">
            </div>
            <div class="modal-botoes">
                <button type="button" onclick="fecharModal('modalFornecedor')">Cancelar</button>
                <button type="submit" class="btn-salvar">Salvar Fornecedor</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEntrada" class="modal-overlay">
    <div class="modal-conteudo">
        <h2>📥 Registrar Entrada</h2>
        <form id="formEntrada">
            <div class="grid-form">
                <select class="selectesFonecedor" name="id_produto" id="selectProduto" required>
                    <option  value="">Produto</option>
                </select>
                <select name="id_fornecedor" id="selectFornecedor">
                    <option class="selectesFonecedor" value="">Selecione o Fornecedor</option>
                </select>
                <input type="number" name="quantidade" step="0.001" placeholder="Quantidade" required>
                <input type="number" name="valor_custo" step="0.01" placeholder="Valor de Custo (Unit.)" required>
                <div style="grid-column: span 2;">
                    <label style="display:block; text-align:left; font-size:0.8rem; color: #666; margin-bottom:5px;">Data/Hora Manual:</label>
                    <input type="datetime-local" name="data_entrada" required style="width: 100%;">
                </div>
            </div>
            <div class="modal-botoes">
                <button type="button" onclick="fecharModal('modalEntrada')">Cancelar</button>
                <button type="submit" class="btn-salvar">Confirmar Entrada</button>
            </div>
        </form>
    </div>
</div>

<script src="js/estoque/modal.js"></script>
<script src="js/estoque/fornecedores.js"></script>
<script src="js/estoque/entradas.js"></script>
<script src="js/estoque/listagem.js"></script>
<script src="js/estoque/listagemzeraestoque.js?v=<?php echo time(); ?>"></script>


</body>
</html>