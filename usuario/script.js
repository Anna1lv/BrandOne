function addInteresse(game, classBlock){
    //mudaImagem(classBlock);
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
      console.log('-->' + this.responseText);
    }
    xhttp.open("GET", "addinteresse.php?interesse=" + game, true);
    xhttp.send();
    atualizaEstado();
}

function mudaImagem(classBlock){
  document.querySelector("."+classBlock).backgroundImage = "url(" + classBlock  + "2.png)";
}

function atualizaEstado(){
  const xhttp = new XMLHttpRequest();
  xhttp.onload = function() {
    let estado = JSON.parse(this.responseText);

    if(estado.mine){
      document.getElementById('mine').style.backgroudImage = "url(mine2.png)";
    }
    else {
      document.getElementById('mine').style.backgroudImage = "url(xx1.png)";
    }

    if(estado.tlou){
      document.getElementById('tlou').style.backgroudImage = "url(xx2.png)";
    }
    else {
      document.getElementById('tlou').style.backgroudImage = "url(xx1.png)";
    }

  }
  xhttp.open("GET", "verificainteresse.php", true);
  xhttp.send();
}