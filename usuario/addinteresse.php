<?php

    session_start();
	
    $nickname = $_SESSION['nickname'];
	$interesse = $_GET['interesse'];
	
	/* Conectando com o banco de dados para cadastrar registros */
	$datasource = 'mysql:host=localhost;dbname=brandone';
	$user = 'root';
	$pass = 'vertrigo';
	$db = new PDO($datasource, $user, $pass);
	
	$query = "INSERT INTO interesse (nickname_usu, jogo) VALUES(?, ?)";			
	$stm = $db->prepare($query);
	$stm->bindParam(1, $nickname);
	$stm->bindParam(2, $interesse);
	
	if($stm->execute()) {
		print "<p>Cadastro efetuado com sucesso</p>";
		print "<a href='paginainicial.php'>Voltar</a>";
	}
	else {
		print "<p>Erro ao cadastrar usuário!</p>";
		print "<a href='cadastra.php'>Voltar</a>";
	}	


?>