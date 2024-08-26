<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/Lâmpada - BrandOne.png">
</head>
<?php
// Inicia a sessão.
session_start();

// Pegando os dados de login enviados.
$usuario = $_POST['nickname'];
$senha = $_POST['senha'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

/* Conectando com o banco de dados para cadastrar registros */
$datasource = 'mysql:host=localhost;dbname=brandone';
$nickname = 'root';
$senha = 'vertrigo';
$db = new PDO($datasource, $nickname, $senha);
	
$query = "SELECT * FROM usuario WHERE login=? AND senha=?";
$stm = $db->prepare($query);
$stm->bindParam(1, $usuario);
$stm->bindParam(2, $senha);
$stm->bindParam(3, $email);
$stm->bindParam(4, $telefone);
$stm->execute();

if ($stm -> fetch()) {
	// Login efetuado com sucesso.

	// Armazenando usuário na sessão.
	$_SESSION['nickname'] = $nickname;
	
	// Redirecionando para a página inicial.
	header("location:index.php");
} else {
	// Caso usuário ou senha estejam incorretos.
	print "<p>Usuário e/ou Senha Inválidos!</p>";
	print "<a href='login.php'>Voltar</a>";
}
?>
