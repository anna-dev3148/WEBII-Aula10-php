<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Oferta</title>
</head>
<body>
    <p><a href="ofertas.php">Ver Ofertas</a> | <a href="sair.php">Sair</a></p>
    <h2>Cadastrar Nova Oferta</h2>

    <form action="salvar_oferta.php" method="POST" enctype="multipart/form-data">
        <label for="">Nome do Produto/Oferta:</label><br>
        <input type="text" name="nome"><br><br>

        <label for="">Descrição:</label><br>
        <input type="text" name="descricao"><br><br>

        <label for="">Foto:</label><br>
        <input type="file" name="foto"><br><br>

        <label for="">Link da Oferta:</label><br>
        <input type="text" name="link"><br><br>

        <label for="">Valor (ex: 99.90):</label><br>
        <input type="text" name="valor"><br><br>

        <input type="submit" value="Salvar Oferta">
    </form>
</body>
</html>