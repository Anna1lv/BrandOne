<?php

    session_start();
	
    $nickname = $_SESSION['nickname'];
	$interesse = $_GET['interesse'];
	
	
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
	$id_interesse = 0;
	$status = '';
	if($row = $stm->fetch()) {
		$id_interesse = $row['id_interesse'];
		$status = $row['status'];
		print "<p>Atividade já adicionada</p>";		
	}
	else {
		print "<p>Erro ao buscar interesse</p>";	
	}

	if($id_interesse && $status == 'ativo'){
		// deixar o status inativo
		$query = "UPDATE interesse SET status = 2 WHERE id_interesse = ?";			
		$stm = $db->prepare($query);
		$stm->bindParam(1, $id_interesse);
		$r = $stm->execute();
		
		if($r) {
			print "<p>Status atualizada para inativo</p>";		
		}
		else {
			print "<p>Erro ao atualizar interesse</p>";	
		}
	}
	else if ($id_interesse && $status == 'inativo'){

		// deixar o status ativo
		$query = "UPDATE interesse SET status = 1 WHERE id_interesse = ?";			
		$stm = $db->prepare($query);
		$stm->bindParam(1, $id_interesse);
		$r = $stm->execute();
		
		if($r) {
			print "<p>Status atualizada para ativo</p>";		
		}
		else {
			print "<p>Erro ao atualizar interesse</p>";
		}
	}
	else if ($id_interesse == 0){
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