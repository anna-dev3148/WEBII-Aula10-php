<?php
session_start();

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "barrefertas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$email = $_POST['email'];
$senha_user = $_POST['senha'];

$comando = "SELECT id, nome FROM usuarios WHERE email = '$email' AND senha = '$senha_user'";
$stm = $conexao->prepare($comando);
$stm->execute();

if ($dados = $stm->fetch(PDO::FETCH_ASSOC)) {
    $_SESSION['id_usuario'] = $dados['id'];
    $_SESSION['nome'] = $dados['nome'];

    header("Location: ofertas.php");
} else {
    echo "E-mail ou senha incorretos!<br><br>";
    echo "<a href='login.html'>Tentar novamente</a>";
}

$conexao = null;
?>