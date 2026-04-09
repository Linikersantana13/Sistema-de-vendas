<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pastel e Cana Mouraria 🍦</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>PASTEL & CANA MOURARIA</h2>
            <br>
            <p>Seja bem-vindo! Faça seu login abaixo:</p>
            <br>
<br>

            
            <form action="php/validalogin.php" method="POST">
                <div class="input-group">
                    <label for="usuario">👤 Usuário:</label>
                    <input type="text" name="usuario" id="usuario" required placeholder="Digite seu usuário">
                </div>
                
                <div class="input-group">
                    <label for="senha">🔑 Senha:</label>
                    <input type="password" name="senha" id="senha" required placeholder="Digite sua senha">
                </div>
                
<br>
                
                <button type="submit" class="btn-login">Entrar no Sistema 🚀</button>
            </form>
        </div>
    </div>
</body>
</html>
