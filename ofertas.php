<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.html");
}

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "barrefertas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$id_logado = $_SESSION['id_usuario'];
$comando = "SELECT * FROM ofertas ORDER BY id DESC";
$stm = $conexao->prepare($comando);
$stm->execute();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ofertas Cadastradas</title>
</head>
<body>
    <p>Olá, <?php echo $_SESSION['nome']; ?> | <a href="nova_oferta.php">Cadastrar Oferta</a> | <a href="sair.php">Sair</a></p>
    <h2>Ofertas Mais Recentes</h2>

    <?php
    while ($oferta = $stm->fetch(PDO::FETCH_ASSOC)) {
        $id_oferta = $oferta['id'];

        echo "<hr>";
        echo "<a href='oferta.php?id=$id_oferta'><img src='imagens/" . $oferta['foto'] . "' width='150'></a><br>";
        echo "<p>Valor: R$ " . $oferta['valor'] . "</p>";

        if ($oferta['id_usuario'] == $id_logado) {
            echo "<form action='apagar_oferta.php' method='POST'>
                    <input type='hidden' name='id_oferta' value='$id_oferta'>
                    <input type='submit' value='Apagar Oferta'>
                  </form>";
        }
    }
    $conexao = null;
    ?>
</body>
</html>