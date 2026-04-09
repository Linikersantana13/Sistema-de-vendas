<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/licenca.css">
    <title>Ativar Sistema - Mouraria PDV</title>
</head>
<body>
    <div class="container-licenca">
        <span class="icon-bloqueio">🔑</span>
        <h1>Ativação do Sistema</h1>
        <p>Insira abaixo a chave de licença de 30 dias fornecida pelo administrador para liberar o acesso.</p>
        
        <form action="php/processar_ativacao.php" method="POST">
            <input type="text" name="chave" required placeholder="XXXX-XXXX-XXXX-XXXX" 
                   style="width: 100%; padding: 12px; margin-bottom: 20px; border: 2px solid #ddd; border-radius: 8px; text-align: center; font-family: monospace; font-size: 16px;">
            
            <button type="submit" class="btn-ativar" style="border: none; width: 100%; cursor: pointer;">
                ATIVAR AGORA
            </button>
        </form>

        <div class="rodape-suporte">
            Precisa de uma chave? Entre em contato com o suporte.
        </div>
    </div>
</body>
</html>