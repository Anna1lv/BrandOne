<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/Lâmpada - BrandOne.png">
</head>
<?php	
	/* Recebendo os dados do formul�rio */
	$nickname = $_POST['nickname'];
	$senha = $_POST['senha'];
	$email = $_POST['email'];
	$telefone = $_POST['telefone'];
	
	/* Conectando com o banco de dados para cadastrar registros */
	$datasource = 'mysql:host=localhost;dbname=brandone';
	$user = 'root';
	$pass = 'vertrigo';
	$db = new PDO($datasource, $user, $pass);
	
	$query = "INSERT INTO usuario (nickname_usu, senha_usu, email_usu, telefone_usu) VALUES(?, ?, ?, ?)";			
	$stm = $db->prepare($query);
	$stm->bindParam(1, $nickname);
	$stm->bindParam(2, $senha);
	$stm->bindParam(3, $email);
	$stm->bindParam(4, $telefone);
		
	if($stm->execute()) {
		header("location:interesse.php");
	}
	else {
		header("location:cadastraincorreto.php");
	}	

?>