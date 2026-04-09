<?php
// cadastrousuario.php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

// Segurança: Apenas Gerente pode acessar esta página
if (!isset($_SESSION['id_usuario']) || $_SESSION['nivel'] !== 'Gerente') {
    echo "<script>alert('Acesso negado! Área restrita a Gerentes.'); window.location.href='ajustes.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuários - Mouraria 🍦</title>
    <link rel="stylesheet" href="css/cadastrousuario.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>👥 Gerenciamento de Usuários</h2>
            <a href="ajustes.php" class="btn-voltar">⬅️ Voltar</a>
        </header>

        <section class="form-section">
            <form action="php/salvarusuario.php" method="POST">
                <div class="input-row">
                    <input type="text" name="usuario" placeholder="Nome de Usuário" required>
                    <input type="password" name="senha" placeholder="Senha" required>
                    <select name="nivel">
                        <option value="Caixa">Caixa 🛒</option>
                        <option value="Gerente">Gerente 🔑</option>
                    </select>
                    <button type="submit" class="btn-salvar">Cadastrar ➕</button>
                </div>
            </form>
        </section>

        <hr>

        <section class="table-section">
            <h3>Usuários Ativos</h3>
            <table>
                <thead>
                    <tr>
                        <th>Usuário</th>
                        <th>Nível</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Busca todos os usuários no banco
                    $sql = "SELECT id, usuario, nivel FROM usuarios";
                    $res = $conn->query($sql);
                    while($user = $res->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo $user['usuario']; ?></td>
                        <td><?php echo $user['nivel']; ?></td>
                        <td>
                            <a href="php/excluirusuario.php?id=<?php echo $user['id']; ?>" class="btn-excluir" onclick="return confirm('Deseja excluir?')">🗑️</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>