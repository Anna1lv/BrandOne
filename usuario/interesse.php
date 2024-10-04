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
        <div class='mine' onclick="addInteresse(1, 'mine')"></div>
        <div class='oneshot' onclick="addInteresse(2)"></div>
        <div class='thesims' onclick="addInteresse(3)"></div>
        <div class='hollowknight' onclick="addInteresse(4)"></div>
        <div class='cuphead' onclick="addInteresse(5)"></div>
    </div>
    <div class=interesse2>
        <div class='stardewvalley' onclick="addInteresse(6)"></div>
        <div class='mario' onclick="addInteresse(7)"></div>
        <div class='pokemon' onclick="addInteresse(8)"></div>
        <div class='tlou' onclick="addInteresse(9)"></div>
        <div class='ittwo' onclick="addInteresse(10)"></div>
    </div>
    </div>

    
</body>
</html>
