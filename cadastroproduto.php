<?php
// cadastroproduto.php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos - Pastel e Cana Mouraria 🍦</title>
    <link rel="stylesheet" href="css/cadastroproduto.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>🍦 Gestão de Produtos</h2>
            <a href="ajustes.php" class="btn-voltar">⬅️ Voltar aos Ajustes</a>
        </header>

        <section class="sessao-menor">
            <h3>🏷️ Nova Categoria</h3>
            <form action="php/salvarcategoria.php" method="POST" class="form-inline">
                <input type="text" name="nome_categoria" placeholder="Ex: Picolés, Sorvetes, Bebidas" required>
                <button type="submit">Adicionar ➕</button>
            </form>
        </section>

        <section class="sessao-maior">
            <h3>📝 Novo Produto</h3>
            <form action="php/salvarproduto.php" method="POST" class="form-grid">
                <input type="text" name="nome_produto" placeholder="Nome do Produto" required>
                
                <select name="id_categoria" required>
                    <option value="">Selecione a Categoria</option>
                    <?php
                    $cat_res = $conn->query("SELECT * FROM categorias ORDER BY nome_categoria ASC");
                    while($cat = $cat_res->fetch_assoc()){
                        echo "<option value='".$cat['id']."'>".$cat['nome_categoria']."</option>";
                    }
                    ?>
                </select>

                <select name="unidade_medida" required>
                    <option value="UN">Unidade (UN)</option>
                    <option value="KG">Peso (KG)</option>
                </select>

                <input type="number" step="0.01" name="valor" placeholder="Preço Base (R$)" required>
                
                <input type="text" name="codigo_barras" placeholder="Código de Barras (Opcional)">

                <button type="submit" class="btn-verde">Cadastrar Produto 🚀</button>
            </form>
        </section>

        <section class="listagem-produtos">
            <?php
            $res_cat = $conn->query("SELECT * FROM categorias ORDER BY nome_categoria ASC");
            while($cat = $res_cat->fetch_assoc()):
            ?>
                <div class="categoria-bloco">
                    <h4>📂 <?php echo $cat['nome_categoria']; ?></h4>
                    <table>
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Cód. Barras</th>
                                <th>Medida</th>
                                <th>Preço Base</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $cat_id = $cat['id'];
                            $sql_p = "SELECT * FROM produtos WHERE id_categoria = $cat_id ORDER BY nome_produto ASC";
                            $res_p = $conn->query($sql_p);
                            while($p = $res_p->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $p['nome_produto']; ?></td>
                                <td style="color: #888; font-size: 0.85rem;"><?php echo $p['codigo_barras'] ? $p['codigo_barras'] : '-'; ?></td>
                                <td><strong><?php echo $p['unidade_medida']; ?></strong></td>
                                <td>R$ <?php echo number_format($p['valor'], 2, ',', '.'); ?></td>
                                <td>
                                    <a href="editarproduto.php?id=<?php echo $p['id']; ?>" title="Editar">✏️</a>
                                    <a href="php/excluirproduto.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Deseja excluir?')" title="Excluir">🗑️</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endwhile; ?>
        </section>
    </div>
</body>
</html>