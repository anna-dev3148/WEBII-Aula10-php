<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "barrefertas";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco", $usuario, $senha);

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha_user = $_POST['senha'];

$comando = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha_user')";
$linhas = $conexao->exec($comando);

if ($linhas > 0) {
    echo "Usuário cadastrado com sucesso!<br><br>";
    echo "<a href='login.html'>Ir para o login</a>";
} else {
    echo "Erro ao cadastrar usuário!";
}

$conexao = null;
?>