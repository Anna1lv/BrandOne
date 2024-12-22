<?php
// Inicia a sessão.
session_start();

// Pegando os dados de login enviados.
$nickname = $_POST['nickname'];
$senha = $_POST['senha'];


/* Conectando com o banco de dados para cadastrar registros */
$datasource = 'mysql:host=localhost;dbname=brandone';
$user = 'root';
$pass = 'vertrigo';
$db = new PDO($datasource, $user, $pass);
	
$query = "SELECT * FROM usuario WHERE nickname_usu=? AND senha_usu=?";
$stm = $db->prepare($query);
$stm->bindParam(1, $nickname);
$stm->bindParam(2, $senha);
$stm->execute();

if ($stm -> fetch()) {
	// Login efetuado com sucesso.

	// Armazenando usuário na sessão.
	$_SESSION['nickname'] = $nickname;
	
	// Redirecionando para a página inicial.
	header("location:/Brandone/timeline/tml.php");
	
} else {
	// Caso usuário ou senha estejam incorretos.
	//print "<p>Usuário e/ou Senha Inválidos!</p>";
	//print "<a href='login.php'>Voltar</a>";
	header("location:/Brandone/usuario/loginincorreto.php");
}

if(!$stm->execute()) {
	echo "Erro: " . implode(":", $stm->errorInfo());
}

?>
