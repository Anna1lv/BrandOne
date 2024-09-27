<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=x, initial-scale=1.0">
    <title>BrandOne</title>
    <link rel="stylesheet" href="interesse.css">
    <link rel="icon" type="image/x-icon" href="../img/Lâmpada - BrandOne.png">
</head>
<body>
    
    <nav class="menu">
        <div class="menulogo">
        </div>
        <div class='login'> 
            <a href='../index.php'>Sair</a>
        </div>
    </nav> 
   

    <div class='tudo'>     
    
    <div class=interesse1>
        <div class='mine' onclick="window.open('addinteresse.php?interesse=1','_self')"></div>
        <div class='one' onclick="window.open('addinteresse.php?interesse=2','_self')">OneShot</div>
        <div class='one' onclick="window.open('addinteresse.php?interesse=3','_self')">OneShot</div>
        <div class='one' onclick="window.open('addinteresse.php?interesse=4','_self')">OneShot</div>
    </div>
    <div class=interesse2>
        <div class='one' onclick="window.open('addinteresse.php?interesse=5','_self')">Minecraft</div>
        <div class='one' onclick="window.open('addinteresse.php?interesse=6','_self')">OneShot</div>
        <div class='one' onclick="window.open('addinteresse.php?interesse=7','_self')">OneShot</div>
        <div class='one' onclick="window.open('addinteresse.php?interesse=8','_self')">OneShot</div>
    </div>
    </div>

    
</body>
</html>
