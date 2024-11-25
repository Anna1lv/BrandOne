<html>
	<head>
		<title>Login</title>
		<link rel="stylesheet" href="style.css">
	</head>
	<body class='login'>
	<div class='sair'> 
            <a class='saircor'href='login.php'>Voltar</a>
        </div>
		<div class='corpo'>
		<div class='centralizar'> 
			<div class='boxCenter'>
				<div class='deixarreto'>
				<h3 class='cadastroh3'>Cadastro</h3>
				<form method="post" action="salva.php">
					<label class='mylabel'>Nickname:</label>
					<input class= 'input' required name="nickname" size="17" placeholder="Digite seu nickname" maxlenght="40"/><br>
					<label class='mylabel'>Senha:</label>
					<input class= 'input' required type="password" name="senha" size="17" placeholder="Digite sua senha"><br>
					<label class='mylabel'>Email:</label>
					<input class= 'input' required name="email" size="17" placeholder="Digite seu email" autocomplete='off'/><br>
            		<label class='mylabel'>Telefone:</label>
					<input class= 'input' required name="telefone" size="17" placeholder="Digite seu telefone"/><br>
					<br><button type="submit">Cadastro</button>
				</form> <br>
				</div>
				
			</div>
		</div>
		</div>

		<div class="logo">
			
		</div>

		<div class = "bk2"> 
		</div>

		
	
		
	


	</body>
</html>