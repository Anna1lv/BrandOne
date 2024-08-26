<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/Lâmpada - BrandOne.png">
</head>
<?php
// Inicia a sessão.
session_start();

// Verificando se a variável user existe na sessão.
if (isset($_SESSION['nickname'])) {
	// Caso exista ela é removida da sessão.
	unset($_SESSION['nickname']);
}
header("location:index.php");
?>
