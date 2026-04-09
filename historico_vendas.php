<?php
session_start();
include_once("php/verificar_licenca.php");
if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Histórico de Vendas - Mouraria</title>
    <link rel="stylesheet" href="css/vendabalcao.css">
    <style>
        .tabela-historico { width: 95%; margin: 20px auto; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .tabela-historico th, .tabela-historico td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .tabela-historico th { background-color: #2c3e50; color: white; }
        
        /* LINHA DE CANCELAMENTO EM VERMELHO */
        .venda-cancelada { 
            position: relative; 
            background-color: #fff5f5 !important; 
            color: #999 !important; 
        }
        .venda-cancelada td { position: relative; }
        .venda-cancelada::after {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 2px;
            background: #e74c3c; /* Linha vermelha por cima */
            z-index: 1;
            opacity: 0.7;
        }

        .btn-voltar-hist { display: inline-block; margin: 20px; padding: 10px 20px; background: #34495e; color: white; text-decoration: none; border-radius: 5px; }
        .filtro-container { background: white; padding: 20px; margin: 20px auto; width: 95%; border-radius: 10px; display: flex; align-items: center; gap: 15px; }

        /* MODAL DE SENHA */
        #modal-senha-cancelar {
            display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8);
            justify-content: center; align-items: center; z-index: 9999;
        }
        .modal-conteudo { background: white; padding: 30px; border-radius: 15px; text-align: center; width: 350px; }
        .modal-conteudo input { width: 100%; padding: 12px; margin: 15px 0; border: 1px solid #ccc; border-radius: 8px; text-align: center; font-size: 1.2rem; }
        .btn-confirmar { background: #e74c3c; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; }
        .btn-cancelar-modal { background: #eee; border: none; padding: 8px; margin-top: 10px; cursor: pointer; color: #666; width: 100%; }
    </style>
</head>
<body style="background: #f4f7f6;">

    <header class="topo-pdv">
        <div class="logo-sutil">📊 Histórico de Vendas</div>
        <a href="balcao.php" class="btn-voltar-hist">⬅️ Voltar ao Balcão</a>
    </header>

    <div class="filtro-container">
        <label><strong>Filtrar Data:</strong></label>
        <input type="date" id="filtro-data" value="<?php echo date('Y-m-d'); ?>" onchange="carregarHistorico()">
        <button onclick="carregarHistorico()" style="padding: 8px 15px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer;">🔍 Buscar</button>


<?php if ($_SESSION['nivel'] === 'Gerente'): ?>
    <a style="background:#e74c3c; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;" href='cancelamentos.php'>
        🚫 Ver Cancelamentos
    </a>
<?php endif; ?>


<button onclick="window.print()" style="background: #2980b9; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: bold; cursor: pointer; margin-left: 10px;">
    🖨️ Imprimir A4
</button>


    </div>

    <table class="tabela-historico">
        <thead>
            <tr>
                <th>Hora</th>
                <th>Produtos Vendidos</th>
                <th>Pagamento</th>
                <th>Total</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody id="corpo-historico"></tbody>
    </table>

    <div id="modal-senha-cancelar">
        <div class="modal-conteudo">
            <h3>🔒 Autorização Gerente</h3>
            <p>Digite a senha para cancelar a venda #<span id="venda-id-display"></span></p>
            <input type="password" id="senha-gerente-modal" placeholder="Senha do Gerente">
            <button class="btn-confirmar" onclick="processarCancelamento()">Confirmar Cancelamento</button>
            <button class="btn-cancelar-modal" onclick="fecharModalSenha()">Voltar</button>
        </div>
    </div>

    <script>
        let vendaParaCancelar = null;

        function carregarHistorico() {
            const dataFiltro = document.getElementById('filtro-data').value;
            const tbody = document.getElementById('corpo-historico');
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;">Carregando...</td></tr>';

            fetch(`php/get_historico_vendas.php?data=${dataFiltro}`)
                .then(res => res.json())
                .then(data => {
                    tbody.innerHTML = '';
                    data.forEach(venda => {
                        const isCancelada = (venda.status === 'Cancelada');
                        const trClass = isCancelada ? 'class="venda-cancelada"' : '';
                        const btn = isCancelada ? '<b style="color:red">ESTORNADA</b>' : `<button onclick="abrirModalSenha(${venda.id})" style="background:#e74c3c; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">❌ Cancelar</button>

                        <button onclick="imprimir(${venda.id})" style="background:#2980b9; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">🖨️ Imprimir</button>


                    `;


                        tbody.innerHTML += `
                            <tr ${trClass}>
                                <td><strong>${venda.hora}</strong></td>
                                <td class="itens-detalhe">${venda.itens || 'Sem itens'}</td>
                                <td style="font-size: 0.8rem;">${venda.pagamentos || 'Pendente'}</td>
                                <td style="font-weight: bold; color: ${isCancelada ? '#999' : '#27ae60'};">R$ ${venda.total}</td>
                                <td>${btn}</td>
                            </tr>
                        `;
                    });
                });
        }

        function abrirModalSenha(id) {
            vendaParaCancelar = id;
            document.getElementById('venda-id-display').innerText = id;
            document.getElementById('modal-senha-cancelar').style.display = 'flex';
            document.getElementById('senha-gerente-modal').focus();
        }

        function fecharModalSenha() {
            document.getElementById('modal-senha-cancelar').style.display = 'none';
            document.getElementById('senha-gerente-modal').value = '';
        }

        function processarCancelamento() {
            const senha = document.getElementById('senha-gerente-modal').value;
            if(!senha) return alert("Digite a senha!");

            fetch('php/cancelar_venda.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id_venda=${vendaParaCancelar}&senha=${encodeURIComponent(senha)}`
            })
            .then(res => res.json())
            .then(data => {
                alert(data.mensagem);
                if (data.sucesso) {
                    fecharModalSenha();
                    carregarHistorico();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', carregarHistorico);
    </script>
    <script src="js/imprimirvenda.js"></script>
</body>
</html>