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
    <script src="script.js"></script>
</head>
<body>
    
    <nav class="menu">
        <div class="menulogo">
        </div>
        <div class='sair'> 
            <a href='../index.php'>Sair</a>
        </div>
        <div class='selecione'>Selecione seus interesses</div>
        <div class='prosseguir'>Prosseguir</div>
    </nav> 
   

    <div class='tudo'>     
    
    <div class=interesse1>
        <div class='mine' onclick="addInteresse(1)"></div>
        <div class='oneshot' onclick="window.open('addinteresse.php?interesse=2','_self')"></div>
        <div class='thesims' onclick="window.open('addinteresse.php?interesse=3','_self')"></div>
        <div class='hollowknight' onclick="window.open('addinteresse.php?interesse=4','_self')"></div>
        <div class='cuphead' onclick="window.open('addinteresse.php?interesse=5','_self')"></div>
    </div>
    <div class=interesse2>
        <div class='stardewvalley' onclick="window.open('addinteresse.php?interesse=6','_self')"></div>
        <div class='mario' onclick="window.open('addinteresse.php?interesse=7','_self')"></div>
        <div class='pokemon' onclick="window.open('addinteresse.php?interesse=8','_self')"></div>
        <div class='tlou' onclick="window.open('addinteresse.php?interesse=9','_self')"></div>
        <div class='ittwo' onclick="window.open('addinteresse.php?interesse=10','_self')"></div>
    </div>
    </div>

    
</body>
</html>
