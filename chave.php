<?php
// gerar_chave_mestre.php

// MANTENHA ESTA CHAVE EXATAMENTE COMO ESTÁ (É a segurança dos seus clientes)
$secret_key = "MOURARIA_SORVETES_TOP_SECRET_2024"; 

// Lógica de criptografia (Não alterada para manter compatibilidade)
function gerarLicenca($dias, $secret) {
    $data_expira = date('Y-m-d', strtotime("+$dias days"));
    $assinatura = hash_hmac('sha256', $data_expira, $secret);
    return strtoupper(date('dmY', strtotime($data_expira)) . "-" . substr($assinatura, 0, 10));
}

$chave_gerada = "";
$data_final = "";
$dias_selecionados = "";

// Processa o formulário ao clicar no botão
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dias'])) {
    $dias_selecionados = (int)$_POST['dias'];
    if ($dias_selecionados > 0) {
        $chave_gerada = gerarLicenca($dias_selecionados, $secret_key);
        $data_final = date('d/m/Y', strtotime("+$dias_selecionados days"));
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Chave Mestre - Mouraria</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        h2 { color: #2c3e50; margin-bottom: 20px; }
        label { display: block; margin-bottom: 10px; color: #7f8c8d; font-weight: bold; }
        input[type="number"] { width: 80%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 1.1rem; outline: none; transition: border-color 0.3s; margin-bottom: 20px; text-align: center; }
        input[type="number"]:focus { border-color: #3498db; }
        button { background-color: #2ecc71; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-size: 1rem; font-weight: bold; cursor: pointer; transition: background 0.3s; width: 100%; }
        button:hover { background-color: #27ae60; }
        .resultado { margin-top: 25px; padding: 20px; background-color: #ebf5fb; border-radius: 10px; border: 1px dashed #3498db; animation: fadeIn 0.5s; }
        .chave { display: block; font-size: 1.4rem; color: #e74c3c; font-family: 'Courier New', Courier, monospace; font-weight: bold; margin-bottom: 10px; letter-spacing: 1px; word-break: break-all; }
        .info { font-size: 0.9rem; color: #34495e; }
        .copy-btn { margin-top: 10px; font-size: 0.8rem; color: #3498db; text-decoration: underline; cursor: pointer; background: none; border: none; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="card">
    <h2>🔑 Gerador de Licença</h2>
    
    <form method="POST">
        <label for="dias">Quantidade de dias para liberar:</label>
        <input type="number" id="dias" name="dias" value="<?php echo $dias_selecionados ?: 30; ?>" min="1" required>
        <button type="submit">Gerar Chave Agora 🚀</button>
    </form>

    <?php if ($chave_gerada): ?>
        <div class="resultado" id="area-resultado">
            <label>Código para o Cliente:</label>
            <span class="chave" id="chave-texto"><?php echo $chave_gerada; ?></span>
            <div class="info">
                🗓️ Válido até: <strong><?php echo $data_final; ?></strong><br>
                ⏳ Total: <?php echo $dias_selecionados; ?> dias
            </div>
            <button class="copy-btn" onclick="copiarChave()">Copiar Código</button>
        </div>
    <?php endif; ?>
</div>

<script>
    function copiarChave() {
        const texto = document.getElementById('chave-texto').innerText;
        navigator.clipboard.writeText(texto).then(() => {
            const btn = document.querySelector('.copy-btn');
            btn.innerText = '✅ Copiado!';
            setTimeout(() => { btn.innerText = 'Copiar Código'; }, 2000);
        });
    }
</script>

</body>
</html>