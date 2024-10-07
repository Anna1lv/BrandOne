<?php
    session_start();	
    $nickname = $_SESSION['nickname'];
	
	$interesses = ['mine' => false, 'oneshot' => false, 'thesims' => false, 'hollowknight' => false, 'cuphead' => false,
				   'stardewvalley' => false, 'mario' => false, 'pokemon' => false, 'tlou' => false, 'ittwo' => false];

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
		$interesses[$jogo] = true;		
	}
	$r = json_encode($interesses);
	print $r;
?>