<?php

    session_start();
	
    $nickname = $_SESSION['nickname'];
	$interesse = $_GET['interesse'];
	
	// CORRIGIR, para os nomes ficarem exatamente como o ENUM
	$interesses = [1 => 'minecraft', 2 => 'oneshot', 3 => 'thesims', 4 => 'hollownight', 5 => 'cuphead', 6 => 'stardewvalley', 7 => 'supermario', 8 => 'pokemon', 9 => 'tlou', 10 => 'ittwo'];

	/* Conectando com o banco de dados para cadastrar registros */
	$datasource = 'mysql:host=localhost;dbname=brandone';
	$user = 'root';
	$pass = 'vertrigo';
	$db = new PDO($datasource, $user, $pass);

	$query = "SELECT * FROM interesse WHERE nickname_usu = ?  AND jogo = ?";			
	$stm = $db->prepare($query);
	$stm->bindParam(1, $nickname);
	$stm->bindParam(2, $interesses[$interesse]);
	$r = $stm->execute();
	print "-- $nickname";
	print "-- ". $interesses[$interesse];
	if($row = $stm->fetch()) {
		print_r($row);
		print "<p>Atividade já adicionada</p>";		
	}
	else {
		$query = "INSERT INTO interesse (nickname_usu, jogo) VALUES(?, ?)";			
		$stm = $db->prepare($query);
		$stm->bindParam(1, $nickname);
		$stm->bindParam(2, $interesse);
		
		if($stm->execute()) {
			print "<p>Cadastro efetuado com sucesso</p>";			
		}
		else {
			print "<p>Erro ao cadastrar usuário!</p>";			
		}	
	}

?>