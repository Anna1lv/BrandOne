<?php	
    session_start();	
    $nickname = $_SESSION['nickname'];
	/* Recebendo os dados do formulário */
	$coment = $_POST['coment'];	
	$interesse = $_POST['interesse'];
	
	/* Conectando com o banco de dados para cadastrar registros */
	$datasource = 'mysql:host=localhost;dbname=brandone';
	$user = 'root';
	$pass = 'vertrigo';
	$db = new PDO($datasource, $user, $pass);

	$query = "SELECT * FROM interesse WHERE nickname_usu = ? AND jogo = ?";			
	$stm = $db->prepare($query);
	$stm->bindParam(1, $nickname);
	$stm->bindParam(2, $interesse);
	$stm->execute();
	
	if($row = $stm->fetch()) {
		$id_interesse = $row['id_interesse'];		
	}
	
	$query = "INSERT INTO timeline (coment_timeline, id_interesse, datahora_timeline) VALUES(?, ?, now())";			
	$stm = $db->prepare($query);
	$stm->bindParam(1, $coment);
	$stm->bindParam(2, $id_interesse);
		
	if($stm->execute()) {
		header("location:tml.php?interesse=$interesse");
	}
	else {
		print "<p>Erro ao inserir comentário</p>";
		print_r($stm->errorInfo());
	}

?>