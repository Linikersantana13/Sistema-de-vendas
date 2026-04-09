<?php
session_start();
include_once("php/conexao.php");

if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }

$hoje = date('Y-m-d');
$mes_atual = date('m');
$ano_atual = date('Y');

// Dashboard Queries
$resumo_pendente = $conn->query("SELECT SUM(valor_parcela) as total FROM contas_parcelas WHERE status = 'Pendente' AND MONTH(data_vencimento) = '$mes_atual' AND YEAR(data_vencimento) = '$ano_atual'")->fetch_assoc();
$resumo_vencido = $conn->query("SELECT SUM(valor_parcela) as total FROM contas_parcelas WHERE status = 'Pendente' AND data_vencimento < '$hoje'")->fetch_assoc();
$resumo_pago_hoje = $conn->query("SELECT SUM(valor_parcela) as total FROM contas_parcelas WHERE status = 'Pago' AND DATE(data_pagamento_real) = '$hoje'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Financeiro - Mouraria</title>
    <link rel="stylesheet" href="css/contas.css">
</head>
<body>

<header>
    <div style="display:flex; align-items:center; gap:10px;">
        <span style="font-size: 2rem;">💰</span>
        <h1 style="margin:0; font-size: 1.4rem;">Gestão de Contas a Pagar</h1>
    </div>
    <a href="ajustes.php" class="btn-acao" style="background: #95a5a6; color:white; text-decoration:none;">⬅️ Voltar</a>
</header>

<div class="dashboard-cards">
    <div class="card pendente"><h3>📅 A Pagar (Mês)</h3><p>R$ <?php echo number_format($resumo_pendente['total'] ?? 0, 2, ',', '.'); ?></p></div>
    <div class="card vencido"><h3>⚠️ Total Vencido</h3><p>R$ <?php echo number_format($resumo_vencido['total'] ?? 0, 2, ',', '.'); ?></p></div>
    <div class="card pago"><h3>✅ Pago Hoje</h3><p>R$ <?php echo number_format($resumo_pago_hoje['total'] ?? 0, 2, ',', '.'); ?></p></div>
</div>

<div class="area-acoes">
    <button class="btn-acao" style="background: var(--primary);" onclick="abrirModal('modalConta')">➕ Nova Conta</button>
    <button class="btn-acao" style="background: var(--secondary);" onclick="abrirModal('modalListaFuncionarios')">👥 Gerenciar Funcionários</button>
</div>

<div class="container-tabela">
    <h3>🗓️ Lançamentos</h3>
    <table>
        <thead>
            <tr>
                <th>Vencimento</th>
                <th>Descrição</th>
                <th>Parcela</th> <th>Valor</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT p.*, c.descricao, c.total_parcelas as total_de_parcelas, u.usuario as quem_pagou 
                    FROM contas_parcelas p 
                    JOIN contas_pagar c ON p.id_conta = c.id 
                    LEFT JOIN usuarios u ON p.id_usuario_pagamento = u.id
                    ORDER BY p.status DESC, p.data_vencimento ASC";
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc()):
                $status_real = $row['status'];
                if($status_real == 'Pendente' && strtotime($row['data_vencimento']) < strtotime($hoje)) $status_real = 'Atrasado';
            ?>
            <tr>
                <td><strong><?php echo date('d/m/Y', strtotime($row['data_vencimento'])); ?></strong></td>
                <td><?php echo $row['descricao']; ?></td>
                <td><?php echo $row['numero_parcela'] . "/" . $row['total_de_parcelas']; ?></td>
                <td style="font-weight:bold;">R$ <?php echo number_format($row['valor_parcela'], 2, ',', '.'); ?></td>
                <td><span class="status-badge status-<?php echo $status_real; ?>"><?php echo $status_real; ?></span></td>
                <td>
                    <div style="display:flex; gap:8px;">
                        <?php if($row['status'] == 'Pendente'): ?>
                            <button onclick="solicitarConfirmacaoPagamento(<?php echo $row['id']; ?>)" title="Pagar">✔️</button>
                            <button onclick="solicitarExclusaoConta(<?php echo $row['id_conta']; ?>)" title="Excluir">🗑️</button>
                        <?php else: ?>
                            <button onclick="verInfoPagamento('<?php echo $row['quem_pagou']; ?>', '<?php echo date('d/m/Y H:i', strtotime($row['data_pagamento_real'])); ?>')" title="Ver Detalhes">👁️</button>
                            <button onclick="solicitarExclusaoConta(<?php echo $row['id_conta']; ?>)" title="Excluir Conta Paga">🗑️</button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div id="modalConfirmarExclusao" class="modal-overlay">
    <div class="modal-conteudo" style="max-width: 380px; text-align: center;">
        <h3 style="color: var(--danger);">Excluir Lançamento?</h3>
        <p style="margin: 15px 0; color: #666;">Isso apagará a conta e todas as parcelas vinculadas a ela. Esta ação não pode ser desfeita.</p>
        <div style="display:flex; gap:10px;">
            <button onclick="fecharModal('modalConfirmarExclusao')" style="flex:1; padding:12px; background:#eee; border:none; border-radius:10px; cursor:pointer;">Cancelar</button>
            <button onclick="executarExclusaoConta()" style="flex:1; padding:12px; background:var(--danger); color:white; border:none; border-radius:10px; font-weight:bold; cursor:pointer;">Sim, Excluir</button>
        </div>
    </div>
</div>

<div id="modalConfirmarPagamento" class="modal-overlay">
    <div class="modal-conteudo" style="max-width: 350px; text-align: center;">
        <h3 style="color: var(--primary);">Confirmar Pagamento?</h3>
        <p style="margin: 15px 0; color: #666;">Deseja registrar o pagamento desta conta agora?</p>
        <div style="display:flex; gap:10px;">
            <button onclick="fecharModal('modalConfirmarPagamento')" style="flex:1; padding:12px; background:#eee; border:none; border-radius:10px; cursor:pointer;">Não</button>
            <button onclick="executarBaixaPagamento()" style="flex:1; padding:12px; background:var(--success); color:white; border:none; border-radius:10px; font-weight:bold; cursor:pointer;">Sim, Pagar</button>
        </div>
    </div>
</div>

<div id="modalInfoPagamento" class="modal-overlay">
    <div class="modal-conteudo" style="max-width: 350px;">
        <h3 style="color: var(--success); text-align:center;">✅ Detalhes</h3>
        <hr>
        <p><strong>👤 Pago por:</strong> <span id="info_user"></span></p>
        <p><strong>📅 Data/Hora:</strong> <span id="info_data"></span></p>
        <button onclick="fecharModal('modalInfoPagamento')" style="width:100%; padding:10px; background:#eee; border:none; border-radius:8px; margin-top:10px; cursor:pointer;">Fechar</button>
    </div>
</div>

<div id="modalConta" class="modal-overlay">
    <div class="modal-conteudo">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h2>📝 Nova Despesa</h2>
            <button onclick="fecharModal('modalConta')" style="background:none; border:none; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <div id="group_xml" class="xml-box"><label style="cursor:pointer;">🚀 XML <input type="file" accept=".xml" style="display:none;" onchange="lerXML(this)"></label></div>
        <form id="formConta">
            <div class="form-grid">
                <div class="form-group full"><label>Descrição</label><input type="text" name="descricao" id="input_descricao" required></div>
                <div class="form-group">
                    <label>Categoria</label>
                    <select name="categoria" id="input_categoria" onchange="toggleCamposCategoria()" required>
                        <option value="Estabelecimento">🏠 Estabelecimento</option>
                        <option value="Gestão de Funcionario">👤 Gestão de Funcionario</option>
                        <option value="Fornecedor">📦 Fornecedor</option>
                    </select>
                </div>
                <div class="form-group" id="group_funcionario" style="display:none;">
                    <label>Funcionário</label>
                    <select name="id_funcionario" onchange="atualizarDescricaoFuncionario(this)">
                        <option value="">Selecione...</option>
                        <?php
                        $funcs = $conn->query("SELECT id, nome FROM funcionarios WHERE status = 'Ativo' ORDER BY nome ASC");
                        while($f = $funcs->fetch_assoc()) echo "<option value='{$f['id']}'>{$f['nome']}</option>";
                        ?>
                    </select>
                </div>
                <div class="form-group"><label>Valor Total</label><input type="number" step="0.01" name="valor_total" id="input_valor" required></div>
                
                <div class="form-group">
                    <label>Data 1º Vencimento</label>
                    <input type="date" name="data_primeiro_vencimento" required value="<?php echo $hoje; ?>">
                </div>

                <div class="form-group">
                    <label>Pagamento</label>
                    <select name="tipo_pagamento" id="tipo_pagamento" onchange="toggleParcelas()">
                        <option value="À Vista">À Vista</option>
                        <option value="Parcelado">Parcelado</option>
                    </select>
                </div>
                <div class="form-group" id="group_parcelas" style="display:none;"><label>Parcelas</label><input type="number" name="total_parcelas" value="1" min="1"></div>
                <div class="form-group full" style="background:#f9f9f9; padding:10px; border-radius:8px;">
                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;"><input type="checkbox" name="fixa" value="1"> 🔄 Despesa fixa mensal?</label>
                </div>
            </div>
            <button type="submit" style="width:100%; padding:15px; background:var(--primary); color:white; border:none; border-radius:10px; margin-top:20px; font-weight:bold; cursor:pointer;">💾 Salvar</button>
        </form>
    </div>
</div>

<div id="modalListaFuncionarios" class="modal-overlay">
    <div class="modal-conteudo" style="max-width: 700px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h2>👥 Gerenciar Funcionários</h2>
            <button onclick="fecharModal('modalListaFuncionarios')" style="background:none; border:none; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <button class="btn-acao" style="background: var(--success); margin-bottom:15px;" onclick="abrirModal('modalFuncionario')">➕ Novo Funcionário</button>
        <table style="width:100%">
            <thead><tr><th>Nome</th><th>Cargo</th><th>Ações</th></tr></thead>
            <tbody>
                <?php
                $f_list = $conn->query("SELECT * FROM funcionarios WHERE status = 'Ativo'");
                while($f = $f_list->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $f['nome']; ?></td>
                    <td><?php echo $f['cargo']; ?></td>
                    <td><button onclick="excluirFuncionario(<?php echo $f['id']; ?>)" style="color:var(--danger); border:none; background:none; cursor:pointer;">🗑️ Excluir</button></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modalFuncionario" class="modal-overlay" style="z-index: 1300;">
    <div class="modal-conteudo">
        <div style="display:flex; justify-content:space-between; align-items:center;"><h2>👤 Novo Funcionário</h2><button onclick="fecharModal('modalFuncionario')" style="background:none; border:none; font-size:1.5rem; cursor:pointer;">&times;</button></div>
        <form id="formFuncionario">
            <div class="form-grid">
                <div class="form-group full"><label>Nome</label><input type="text" name="nome" required></div>
                <div class="form-group"><label>Cargo</label><input type="text" name="cargo"></div>
                <div class="form-group"><label>Telefone</label><input type="text" name="telefone"></div>
            </div>
            <button type="submit" style="width:100%; padding:15px; background:var(--success); color:white; border:none; border-radius:10px; margin-top:20px; font-weight:bold; cursor:pointer;">💾 Cadastrar</button>
        </form>
    </div>
</div>

<script src="js/financeiro/contas.js"></script>
</body>
</html>