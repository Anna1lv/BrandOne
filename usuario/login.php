<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
	<link rel="icon" type="image/x-icon" href="../img/Lâmpada - BrandOne.png">
</head>
	<body class='login'>
	<div class='sair'> 
            <a class='saircor'href='../index.php'>Sair</a>
        </div>
		<div class='corpo'>
		<div class='centralizar'> 
			<div class='boxCenter'>
			<div class='deixarreto'>
				<h3 class='loginh3'>Login</h3>
				<form method="post" action="confirmalogin.php">
					<label class='mylabel'>Nickname:</label>
					<input name="nickname" size="17" placeholder="Digite seu nickname" maxlenght="40"/><br>
					<label class='mylabel'>Senha:</label>
					<input type="password" name="senha" size="17" placeholder="Digite sua senha"><br>
					<br>
					<button type="submit">Login</button>
				</form> <br>
				<a  href='cadastra.php'>Não tem login? Cadastre-se.</a>
			</div>
			</div>
		</div>

		<div class="logo">
			
		</div>

		<div class = "bk2"> 
		</div>
		</div>
	</body>
</html>