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
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$link = $_POST['link'];
$valor = $_POST['valor'];

$nome_foto = $_FILES['foto']['name'];
$destino = "imagens/" . $nome_foto;
move_uploaded_file($_FILES['foto']['tmp_name'], $destino);

$comando = "INSERT INTO ofertas (id_usuario, nome, descricao, foto, link, valor) 
            VALUES ($id_usuario, '$nome', '$descricao', '$nome_foto', '$link', $valor)";
$linhas = $conexao->exec($comando);

if ($linhas > 0) {
    echo "Oferta cadastrada com sucesso!<br><br>";
    echo "<a href='ofertas.php'>Ver ofertas cadastradas</a>";
} else {
    echo "Erro ao cadastrar oferta!";
}

$conexao = null;
?>