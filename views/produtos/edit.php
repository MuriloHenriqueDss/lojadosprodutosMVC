<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./assets/edit.css">
</head>

<body>
    <h2>Editar Produto</h2>
    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?= $data['nome'] ?>" required><br><br>

        <label>Preço:</label><br>
        <input type="number" step="0.01" name="preco" value="<?= $data['preco'] ?>" required><br><br>

        <label>Categoria:</label><br>
        <input type="text" name="categoria" value="<?= $data['categoria'] ?>" required><br><br>

        <button type="submit">Atualizar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>

</html>