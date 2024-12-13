<?php

session_start();
$nickname = $_SESSION['nickname'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="perfil.css">
	<link rel="icon" type="image/x-icon" href="../img/Lâmpada - BrandOne.png">
</head>
	<body class='perfil'>
        <div class='bloco1'>
            <div class="informacao">
                <h3>Informações do Usuário</h3>
            </div> 
            <div class="bloco2">
                <div class="foto">
                  
                <?php

$datasource = 'mysql:host=localhost;dbname=brandone';
	$user = 'root';
	$pass = 'vertrigo';
	$db = new PDO($datasource, $user, $pass);


$sql = "SELECT foto FROM usuario WHERE nickname_usu = ?";
$stmt = $db->prepare($sql);
$stmt->bindParam( 1, $nickname);
$stmt->execute();

if ($row = $stmt->fetch()) {
    
    $foto = $row['foto'];


} else {
    die("Usuário não encontrado.");
}
?>
            <img src="imagens/<?php print $foto; ?>" width="100px">
                </div>
                <form action="upload_foto.php" method="POST" enctype="multipart/form-data">
                    <label for="foto">Alterar Foto</label>
                    <input type="file" name="foto" id="foto" accept="image/*" required>
                    <button type="submit">Salvar teste</button>
                </form>  
                <?php 
                $usuario = $_SESSION['nickname'];
                print "<div class='nome'> $nickname</div>";
                ?>
            </div>
        </div>
        

	
	</body>
</html>
