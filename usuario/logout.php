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
