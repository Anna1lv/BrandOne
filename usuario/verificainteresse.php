<?php
    session_start();	
    $nickname = $_SESSION['nickname'];
	
	$interesses = ['minecraft' => false, 'oneshot' => false, 'thesims' => false, 'hollownight' => false, 'cuphead' => false,
				   'stardewvalley' => false, 'supermario' => false, 'pokemon' => false, 'tlou' => false, 'ittwo' => false];

	/* Conectando com o banco de dados para cadastrar registros */
	$datasource = 'mysql:host=localhost;dbname=brandone';
	$user = 'root';
	$pass = 'vertrigo';
	$db = new PDO($datasource, $user, $pass);

	$query = "SELECT * FROM interesse WHERE nickname_usu = ?";			
	$stm = $db->prepare($query);
	$stm->bindParam(1, $nickname);
	$stm->execute();
	
	while($row = $stm->fetch()) {
		$jogo = $row['jogo'];
		$status = $row['status'] == 'ativo' ? true: false;
		$interesses[$jogo] = $status;		
	}
	$r = json_encode($interesses);
	print $r;
?>