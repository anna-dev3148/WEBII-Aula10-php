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
$id_oferta = $_GET['id'];

$stm = $conexao->prepare("SELECT * FROM ofertas WHERE id = $id_oferta");
$stm->execute();
$oferta = $stm->fetch(PDO::FETCH_ASSOC);

$id_dono = $oferta['id_usuario'];
$stm_dono = $conexao->prepare("SELECT nome FROM usuarios WHERE id = $id_dono");
$stm_dono->execute();
$dono = $stm_dono->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes da Oferta</title>
</head>
<body>
    <p><a href="ofertas.php">Voltar para Ofertas</a> | <a href="nova_oferta.php">Nova Oferta</a> | <a href="sair.php">Sair</a></p>

    <h2><?php echo $oferta['nome']; ?></h2>
    <p>Postado por: <?php echo $dono['nome']; ?></p>
    <img src="imagens/<?php echo $oferta['foto']; ?>" width="250"><br>
    <p>Descrição: <?php echo $oferta['descricao']; ?></p>
    <p>Valor: R$ <?php echo $oferta['valor']; ?></p>
    <p>Link: <a href="<?php echo $oferta['link']; ?>"><?php echo $oferta['link']; ?></a></p>

    <?php
    if ($oferta['id_usuario'] == $id_logado) {
        echo "<form action='apagar_oferta.php' method='POST'>
                <input type='hidden' name='id_oferta' value='$id_oferta'>
                <input type='submit' value='Apagar Oferta'>
              </form><br>";
    }
    ?>

    <hr>
    <h3>Deixar um Comentário</h3>
    <form action="comentar.php" method="POST">
        <input type="hidden" name="id_oferta" value="<?php echo $id_oferta; ?>">
        <input type="text" name="comentario">
        <input type="submit" value="Comentar">
    </form>

    <h3>Comentários</h3>
    <?php
    $stm_com = $conexao->prepare("SELECT * FROM comentarios WHERE id_oferta = $id_oferta ORDER BY id DESC");
    $stm_com->execute();

    while ($com = $stm_com->fetch(PDO::FETCH_ASSOC)) {
        $id_com = $com['id'];
        $id_autor = $com['id_usuario'];

        $stm_autor = $conexao->prepare("SELECT nome FROM usuarios WHERE id = $id_autor");
        $stm_autor->execute();
        $autor = $stm_autor->fetch(PDO::FETCH_ASSOC);

        echo "<p><b>" . $autor['nome'] . ":</b> " . $com['comentario'] . "</p>";

        if ($com['id_usuario'] == $id_logado) {
            echo "<form action='apagar_comentario.php' method='POST'>
                    <input type='hidden' name='id_comentario' value='$id_com'>
                    <input type='hidden' name='id_oferta' value='$id_oferta'>
                    <input type='submit' value='Apagar Comentário'>
                  </form><br>";
        }
    }
    $conexao = null;
    ?>
</body>
</html>