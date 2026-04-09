<?php
// ajustes.php
session_start();

// Verificação de segurança: Se não estiver logado, volta para o login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Pegamos o nível de acesso para controlar o que aparece na tela
$nivel_acesso = $_SESSION['nivel'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajustes - Pastel e Cana Mouraria 🍦</title>
    <link rel="stylesheet" href="css/ajustes.css">
</head>
<body>
    <header class="navbar">
        <div class="logo">⚙️ Ajustes do Sistema</div>



      <div class="acoes-ajustes" style="margin-top: 20px; display: flex; gap: 10px; justify-content: center;">
    <a href="balcao.php" class="btn-voltar" style="background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">
        🏠 Ir para o Balcão
    </a>
    
    <a href="php/logout.php" class="btn-sair" style="background: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;" onclick="return confirm('Deseja realmente sair do sistema?')">
        SAIR / LOGOUT 🚪
    </a>
</div>
    </header>

    <main class="container-ajustes">
        <h2>O que você deseja gerenciar hoje?</h2>
        
        <div class="grid-ajustes">
            
            <a href="cadastrousuario.php" class="card-link">
                <div class="card">
                    <span class="card-icon">👥</span>
                    <h3>Cadastro de Usuário</h3>
                    <p>Gerencie quem acessa o sistema.</p>
                </div>
            </a>

            <a href="cadastroproduto.php" class="card-link">
                <div class="card">
                    <span class="card-icon">🍦</span>
                    <h3>Cadastro de Produtos</h3>
                    <p>Adicione ou altere itens e categorias.</p>
                </div>
            </a>

            <?php if ($nivel_acesso === 'Gerente'): ?>
            <a href="relatorio_vendas.php" class="card-link">
                <div class="card">
                    <span class="card-icon">📋️</span>
                    <h3>Relatórios</h3>
                    <p>Visualize vendas e desempenho.</p>
                </div>
            </a>

            <a href="cadastropagamento.php" class="card-link">
                <div class="card">
                    <span class="card-icon">💸</span>
                    <h3>Forma de Pagamento</h3>
                    <p>Criar, editar ou excluir </p>
                </div>
            </a>

            <a href="estoque.php" class="card-link">
                <div class="card">
                    <span class="card-icon"> 📊</span>
                    <h3>Estoque</h3>
                    <p>Criar, editar ou excluir </p>
                </div>
            </a>

              <a href="historico_vendas.php" class="card-link">
                <div class="card">
                    <span class="card-icon">📈</span>
                    <h3>Histórico de Vendas</h3>
                    <p>Criar, editar ou excluir </p>
                </div>
            </a>

              <a href="contas_pagar.php" class="card-link">
                <div class="card">
                    <span class="card-icon">🧾</span>
                    <h3>Contas a Pagar</h3>
                    <p>Criar, editar ou excluir </p>
                </div>
            </a>

              <a href="lista_fiados.php" class="card-link">
                <div class="card">
                    <span class="card-icon">👝</span>
                    <h3>Carteira</h3>
                    <p>Criar, editar ou excluir </p>
                </div>
            </a>

            <?php endif; ?>

        </div>
    </main>
</body>
</html>