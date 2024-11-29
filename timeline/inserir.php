<?php	
	/* Recebendo os dados do formulário */
	$coment = $_POST['coment'];	
	$id_interesse = $_POST['id_interesse'];
	
	/* Conectando com o banco de dados para cadastrar registros */
	$datasource = 'mysql:host=localhost;dbname=brandone';
	$user = 'root';
	$pass = 'vertrigo';
	$db = new PDO($datasource, $user, $pass);
	
	$query = "INSERT INTO timeline (coment, id_interesse, datahora_timeline) VALUES(?, ?, now())";			
	$stm = $db->prepare($query);
	$stm->bindParam(1, $coment);
	$stm->bindParam(2, $id_interesse);
		
	if($stm->execute()) {
		header("location:tml.php");
	}

?>