<html>
	<head>
		<title>Login</title>
		<link rel="stylesheet" href="style.css">
	</head>
	<body class='cadastro'>
		<div class="logo">
			
		</div>
		<div class='boxCenter'>
		<h3>Cadastro de Conta</h3>
		<form method="post" action="salva.php">
			<label class='mylabel'>Nickname:</label>
			<input name="nickname" size="17" placeholder="Digite seu nickname" maxlenght="40"/><br>
			<label class='mylabel'>Senha:</label>
			<input type="password" name="senha" size="17" placeholder="Digite seu senha"/><br>
            <label class='mylabel'>Email:</label>
			<input name="email" size="17" placeholder="Digite seu email" autocomplete='off'/><br>
            <label class='mylabel'>Telefone:</label>
			<input name="telefone" size="17" placeholder="Digite seu telefone"/><br>
			<br><button type="submit">Cadastrar</button>
		</form>
		</div>
	</body>
</html>