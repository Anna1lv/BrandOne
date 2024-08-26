<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/Lâmpada - BrandOne.png">
</head>
<?php
	//Inicia a sessão
	session_start();
 
	//Verifica se há dados ativos na sessão
	if(empty($_SESSION["nickname"]))
	{
		//Caso não exista dados registrados, exige login
		header("Location:login.php");
	}
?>