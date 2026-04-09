<?php
// editarproduto.php
session_start();
include_once("php/conexao.php");
include_once("php/verificar_licenca.php");

if (!isset($_GET['id'])) { header("Location: cadastroproduto.php"); exit(); }

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM produtos WHERE id = $id");
$p = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto - Mouraria</title>
    <link rel="stylesheet" href="css/cadastroproduto.css">
</head>
<body>
    <div class="container">
        <header>
            <h2>✏️ Editar: <?php echo $p['nome_produto']; ?></h2>
            <a href="cadastroproduto.php" class="btn-voltar">⬅️ Cancelar</a>
        </header>

        <form action="php/atualizarproduto.php" method="POST" class="form-grid" style="margin-top: 30px;">
            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
            
            <div class="form-group">
                <label>Nome do Produto</label>
                <input type="text" name="nome_produto" value="<?php echo $p['nome_produto']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Categoria</label>
                <select name="id_categoria" required>
                    <?php
                    $cat_res = $conn->query("SELECT * FROM categorias ORDER BY nome_categoria ASC");
                    while($cat = $cat_res->fetch_assoc()){
                        $sel = ($cat['id'] == $p['id_categoria']) ? "selected" : "";
                        echo "<option value='".$cat['id']."' $sel>".$cat['nome_categoria']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Unidade de Medida</label>
                <select name="unidade_medida" required>
                    <option value="UN" <?php if($p['unidade_medida'] == 'UN') echo 'selected'; ?>>Unidade (UN)</option>
                    <option value="KG" <?php if($p['unidade_medida'] == 'KG') echo 'selected'; ?>>Peso (KG)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Preço Base (R$)</label>
                <input type="number" step="0.01" name="valor" value="<?php echo $p['valor']; ?>" required>
            </div>

            <div class="form-group">
                <label>Código de Barras</label>
                <input type="text" name="codigo_barras" value="<?php echo $p['codigo_barras']; ?>" placeholder="Passe o leitor ou digite...">
            </div>

            <button type="submit" class="btn-verde" style="grid-column: span 2; margin-top: 20px;">Atualizar Produto ✅</button>
        </form>
    </div>
</body>
</html>