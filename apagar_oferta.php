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

$id_usuario = $_SESSION['id_usuario'];
$id_oferta = $_POST['id_oferta'];

$conexao->exec("DELETE FROM comentarios WHERE id_oferta = $id_oferta");
$conexao->exec("DELETE FROM ofertas WHERE id = $id_oferta AND id_usuario = $id_usuario");

$conexao = null;
header("Location: ofertas.php");
?>