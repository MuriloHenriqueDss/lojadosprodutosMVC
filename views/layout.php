<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Gerenciador de Produtos</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>🛒 Sistema de Produtos</h1>
        <a class="botao" href="index.php?action=create">+ Novo Produto</a>
        <hr>
        <?php include($view); ?>
    </div>
</body>
</html>
