function addInteresse(game, classBlock){
    mudaImagem(classBlock);
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
      console.log('-->' + this.responseText);
    }
    xhttp.open("GET", "addinteresse.php?interesse=" + game, true);
    xhttp.send();
}

function mudaImagem(classBlock){
  document.querySelector("."+classBlock).backgroundImage = "url(" + classBlock  + "2.png)";
}