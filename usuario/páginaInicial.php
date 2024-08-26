<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/Lâmpada - BrandOne.png">
</head>
<body>
<?php
//Inclui o arquivo de verifica��o de sess�o.
include_once("verifica.php");
?>
<html>
	<head><title>Pagina Exemplo</title></head>
<body>
	<?php 
		$usuario = $_SESSION['nickname'];
		print "<p>Bem vindo, $nickname!"; 
	?>
	<a href='logout.php'>Sair</a>
	<h3>Exemplo de Aplicação Utilizando Login</h3>
	<p>Este texto so pode ser visualizado por usuarios 
		que estão logados na aplicação.</p>	
</body>	
</html>