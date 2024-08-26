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
		<h3>Login</h3>
		<form method="post" action="confirmalogin.php">
			<label>Nickname:</label>
			<input name="nickname" /><br>
			<label>Senha:</label>
			<input type="password" name="senha" /><br>
            <label>Email:</label>
			<input name="email" /><br>
            <label>Telefone:</label>
			<input name="telefone" /><br>
			<button type="submit">Login</button>
		</form>
		<a href='cadastra.php'>Não tem login? Cadastre-se.</a>
	</body>
</html>