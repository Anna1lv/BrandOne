<?php
// Inicia a sessao.
session_start();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <title>BrandOne</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="image/x-icon" href="img/Lâmpada - BrandOne.png">
</head>
<body>
    
    <nav class="menu">
        <div class="menulogo">
        </div>
<?php    

if (isset($_SESSION['nickname'])) {
	$nickname = $_SESSION['nickname'];
	print "Ola $nickname!<a href='usuario/logout.php'>sair</a>";
} else {
?>
    <a href="usuario/login.php">Login</a>
<?php
}
?>
    </nav> 
    
    <br>
    <br>
    <br>

    <div class="carrossel">
        <img src="img/1.png" class="active" alt="Imagem 1">
        <img src="img/2.png" alt="Imagem 2">
        <img src="img/3.png" alt="Imagem 3">
        <img src="img/4.png" alt="Imagem 4">
        <img src="img/5.png" alt="Imagem 5">
    </div>


    <div class= 'bloco'>
         <div class= 'bloco1'>
             <div class='sobre'>
             <h1>Sobre nós</h1>
         </div>
         <div class='telaInicio2'>
         <h1 class= 'textoInicio2'>A Brand One é uma plataforma que reúne seus interesses em jogos em várias comunidades, permitindo que você se conecte com novas pessoas, 
            compartilhe seus gostos, conheça novos jogos e muito mais! Além disso, apresenta uma interface prática e intuitiva, proporcionando 
            um ambiente confortável para todos.</h1>
        </div>
        <script src="script.js"></script>

        <div class= 'bloco2'>

    </div>
    </div>
    <br>
    <hr>
        <nav class='insta'>
            <img class="ig" src="img/instagram.png" onclick="window.open('https://www.instagram.com/06_liv?igsh=MWYxMHc0eGhsbTVseA==', '_blank')">
            <h3 class='name'>Anna Lívia de Souza</h3>
           
            <img class="ig" src="img/instagram.png" onclick="window.open('https://www.instagram.com/lu.kharoll?igsh=MWw2bXp6NzE2NnBxag==', '_blank')">
            <h3 class='name2'>Luany Tavares</h3>
            
            <img class="ig" src="img/instagram.png" onclick="window.open('https://www.instagram.com/pactiones?igsh=ZHF6aTA2ZnJ0N3Mz', '_blank')">
            <h3 class='name3'>Mateus Pactiones</h3>
        </nav>
</body>
</html>
