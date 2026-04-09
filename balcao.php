<?php
// balcao.php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }

$query = "SELECT * FROM caixas ORDER BY id DESC LIMIT 1";
$result = $conn->query($query);
$caixa = $result->fetch_assoc();
$caixa_bloqueado = (!$caixa || $caixa['status'] === 'Fechado');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDV Pro - Pastel e Cana Mouraria</title>
    <link rel="stylesheet" href="css/vendabalcao.css">
</head>
<body>

<header class="topo-pdv">
    <div class="logo-sutil">🍦 Pastel e Cana Mouraria</div>
    <div class="info-sessao">
        <span>👤 <strong><?php echo $_SESSION['nome_usuario']; ?></strong></span>
        <span>📅 <span id="data-hora"></span></span>
        <a href="fecharcaixa.php" title="Fechar Turno">🚩</a>
        <a href="ajustes.php" class="btn-ajustes-topo">⚙️</a>
        <a href="historico_vendas.php" style="text-decoration: none; background: #3498db; color: white; padding: 5px 12px; border-radius: 8px; font-weight: bold;">📋 Histórico</a>
    </div>
</header>

<main class="pdv-container">
    <?php if ($caixa_bloqueado): ?>
        <div style="flex:1; display:flex; justify-content:center; align-items:center;">
            <div style="background:white; padding:50px; border-radius:30px; text-align:center; box-shadow:0 20px 40px rgba(0,0,0,0.1);">
                <h1 style="font-size:5rem;">🔒</h1>
                <h2>CAIXA FECHADO</h2>
                <button onclick="document.getElementById('modal-abertura').style.display='flex'" style="padding:15px 40px; background:#27ae60; color:white; border:none; border-radius:50px; cursor:pointer; margin-top:20px; font-weight:bold; font-size:1.2rem;">🔓 ABRIR TURNO</button>
            </div>
        </div>
    <?php else: ?>
        <section class="area-produtos">
            <div class="filtros-topo">
                <div class="busca-container">
                    <input type="text" id="input-busca-produto" placeholder="🔍 Digite o nome ou passe o código de barras..." autofocus autocomplete="off">
                </div>
                <nav class="categorias-bar">
                    <button onclick="filtrarCategoria('todas')" class="active">Todas</button>
                    <?php
                    $cats = $conn->query("SELECT * FROM categorias");
                    while($c = $cats->fetch_assoc()) {
                        echo "<button onclick='filtrarCategoria({$c['id']})'>{$c['nome_categoria']}</button>";
                    }
                    ?>
                </nav>
            </div>

            <div class="grid-produtos">
                <?php
                $prods = $conn->query("SELECT * FROM produtos");
                while($p = $prods->fetch_assoc()):
                    $barcode = !empty($p['codigo_barras']) ? trim($p['codigo_barras']) : "";
                ?>
                <div class="card-produto" 
                     data-cat="<?php echo $p['id_categoria']; ?>" 
                     data-barcode="<?php echo $barcode; ?>"
                     onclick="adicionarAoCarrinho(<?php echo $p['id']; ?>, '<?php echo $p['nome_produto']; ?>', <?php echo $p['valor']; ?>, '<?php echo $p['unidade_medida']; ?>')">
                    <span class="emoji-p"><?php echo ($p['unidade_medida'] == 'KG') ? '⚖️' : '🏷️'; ?></span>
                    <p class="nome-p"><?php echo $p['nome_produto']; ?></p>
                    <p class="preco-p">R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?></p>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section class="area-venda">
            <div class="carrinho-header">
                <h3>🛒 Cupom de Venda</h3>
            </div>
            
            <div id="itens-carrinho" class="scroll-carrinho"></div>

            <div class="totais-container">
                <button onclick="confirmarLimparCarrinho()" style="background:none; color:#e74c3c; border:none; cursor:pointer; font-weight:bold; margin-bottom:10px; width:100%; text-align:right;">🗑️ Esvaziar</button>
                
                <div class="linha-total" id="linha-dinamica-final" style="transition: all 0.3s ease; padding: 12px; border-radius: 10px; background-color: #34495e; color: white; display: flex; justify-content: space-between; align-items: center;">
                    <span id="label-total-dinamico" style="font-size: 1.2rem; font-weight: bold; text-transform: uppercase;">TOTAL</span>
                    <span id="total-venda" style="font-size: 1.2rem; font-weight: bold;">R$ 0,00</span>
                </div>
            </div>

            <div class="secao-pagamento">
                <button onclick="abrirModalCliente()" style="width:100%; padding:15px; background:#2980b9; color:white; border:none; border-radius:10px; font-weight:bold; cursor:pointer; margin-bottom:15px; font-size:1rem;">💳 VENDA NA CARTEIRA (FIADO)</button>

                <h4 style="color:#777; font-size:0.9rem; text-transform:uppercase; margin-bottom: 10px;">Forma de Recebimento</h4>
                <div class="controles-pagamento">
                    <select id="metodo-pagamento" style="flex:2;">
                        <?php
                        $fpag = $conn->query("SELECT * FROM formas_pagamento");
                        while($f = $fpag->fetch_assoc()) {
                            echo "<option value='{$f['nome_pagamento']}'>{$f['nome_pagamento']}</option>";
                        }
                        ?>
                    </select>
                    <input type="number" id="valor-pagamento" step="0.01" style="flex:1;" placeholder="R$">
                    <button onclick="adicionarPagamento()" style="background:#8e44ad; color:white; border:none; border-radius:10px; padding:0 15px; cursor:pointer; font-weight:bold;">＋</button>
                </div>
                
                <div id="lista-pagamentos" style="margin-top:10px; font-size:0.85rem; color:#666;"></div>

                <button class="btn-finalizar" onclick="finalizarVenda()">FINALIZAR VENDA ✅</button>
            </div>
        </section>
    <?php endif; ?>
</main>

<div id="modal-cliente-carteira" class="modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:10000; justify-content:center; align-items:center;">
    <div class="modal-conteudo" style="background:white; padding:30px; border-radius:20px; width:400px; text-align:center;">
        <h3 style="color:#2c3e50;">👤 Selecionar Cliente</h3>
        <input type="text" id="busca-cliente" placeholder="Filtrar por nome..." style="width:100%; padding:12px; border:1px solid #ddd; border-radius:10px; margin: 15px 0;">
        <div id="lista-clientes-busca" style="max-height:200px; overflow-y:auto; border:1px solid #eee; border-radius:10px; text-align:left;"></div>
        <div style="display:flex; gap:10px; margin-top:20px;">
            <button onclick="fecharModalCliente()" style="flex:1; padding:12px; background:#eee; border:none; border-radius:10px; cursor:pointer;">Fechar</button>
            <button onclick="abrirModalNovoCliente()" style="flex:1; padding:12px; background:#27ae60; color:white; border:none; border-radius:10px; font-weight:bold; cursor:pointer;">+ Novo Cliente</button>
        </div>
    </div>
</div>

<div id="modal-novo-cliente" class="modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:10001; justify-content:center; align-items:center;">
    <div class="modal-conteudo" style="background:white; padding:30px; border-radius:20px; width:350px; text-align:center;">
        <h3 style="color:#27ae60;">🆕 Cadastrar Cliente</h3>
        <input type="text" id="novo-nome-cliente" placeholder="Nome Completo" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:10px; margin-bottom:10px;">
        <input type="text" id="novo-tel-cliente" placeholder="Telefone" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:10px; margin-bottom:15px;">
        <div style="display:flex; gap:10px;">
            <button onclick="document.getElementById('modal-novo-cliente').style.display='none'" style="flex:1; padding:12px; background:#eee; border:none; border-radius:10px;">Cancelar</button>
            <button onclick="salvarNovoCliente()" style="flex:1; padding:12px; background:#27ae60; color:white; border:none; border-radius:10px; font-weight:bold;">Salvar</button>
        </div>
    </div>
</div>

<div id="modal-quantidade" class="modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:9999; justify-content:center; align-items:center;">
    <div class="modal-conteudo" style="background:white; padding:30px; border-radius:20px; width:350px; text-align:center;">
        <h3 id="modal-titulo-produto" style="color:#8e44ad; margin-bottom:15px;"></h3>
        <p id="modal-instrucao" style="color:#777;"></p>
        <div style="margin:25px 0;">
            <input type="number" id="input-qtd-venda" style="width:150px; padding:15px; font-size:2rem; text-align:center; border:3px solid #eee; border-radius:15px; outline:none; color:#27ae60;">
            <span id="modal-sufixo" style="font-weight:bold; margin-left:10px;"></span>
        </div>
        <div style="display:flex; gap:15px;">
            <button onclick="fecharModalQtd()" style="flex:1; padding:15px; border:none; border-radius:12px; cursor:pointer; font-weight:bold; background:#eee;">CANCELAR</button>
            <button id="btn-confirmar-qtd" style="flex:1; padding:15px; border:none; border-radius:12px; cursor:pointer; font-weight:bold; background:#27ae60; color:#fff;">CONFIRMAR</button>
        </div>
    </div>
</div>

<div id="modal-abertura" class="modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:9999; justify-content:center; align-items:center;">
    <div class="modal-conteudo" style="background:white; padding:30px; border-radius:20px; width:350px; text-align:center;">
        <h2>Abertura de Caixa</h2>
        <form action="php/abrircaixa.php" method="POST">
            <input type="number" step="0.01" name="valor_abertura" placeholder="Troco Inicial R$" style="width:100%; padding:12px; margin:20px 0; border:1px solid #ddd; border-radius:10px;">
            <button type="submit" style="width:100%; padding:15px; background:#27ae60; color:white; border:none; border-radius:10px; font-weight:bold;">ABRIR AGORA</button>
        </form>
    </div>
</div>

<script src="js/pdv/renderizarcarrinho.js"></script>
<script src="js/pdv/calculatroco.js"></script>
<script src="js/pdv/carteira.js"></script>
<script src="js/pdv/core_pdv.js"></script>
<script src="js/pdv/config.js"></script>
<script src="js/pdv/filtrarcategorias.js"></script>
<script src="js/pdv/adicionaritem.js"></script>
<script src="js/pdv/finalizarvenda.js"></script>
<script src="js/pdv/baixarvenda.js"></script>
<script src="js/pdv/limparcarrinho.js"></script>
<script src="js/imprimirvenda.js"></script>
<script>
    setInterval(() => { document.getElementById('data-hora').innerText = new Date().toLocaleString('pt-BR'); }, 1000);
</script>
</body>
</html>