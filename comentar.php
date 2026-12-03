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
$comentario = $_POST['comentario'];

$comando = "INSERT INTO comentarios (id_usuario, id_oferta, comentario) VALUES ($id_usuario, $id_oferta, '$comentario')";
$conexao->exec($comando);

$conexao = null;
header("Location: oferta.php?id=$id_oferta");
?>