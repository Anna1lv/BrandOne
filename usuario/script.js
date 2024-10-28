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
      document.getElementById('mine').style.backgroudImage = "url(mine1.png)";
    }

    if(estado.oneshot){
      document.getElementById('oneshot').style.backgroudImage = "url(oneshot2.png)";
    }
    else {
      document.getElementById('oneshot').style.backgroudImage = "url(oneshot1.png)";
    }

    if(estado.thesims){
      document.getElementById('thesims').style.backgroudImage = "url(thesims2.png)";
    }
    else {
      document.getElementById('thesims').style.backgroudImage = "url(thesims1.png)";
    }

    if(estado.hollowknight){
      document.getElementById('hollowknight').style.backgroudImage = "url(hollowknight2.png)";
    }
    else {
      document.getElementById('hollowknight').style.backgroudImage = "url(hollowknight1.png)";
    }

    if(estado.cuphead){
      document.getElementById('cuphead').style.backgroudImage = "url(cuphead2.png)";
    }
    else {
      document.getElementById('cuphead').style.backgroudImage = "url(cuphead1.png)";
    }

    if(estado.stardewvalley){
      document.getElementById('stardewvalley').style.backgroudImage = "url(stadewvalley2.png)";
    }
    else {
      document.getElementById('stardewvalley').style.backgroudImage = "url(stardewvalley1.png)";
    }

    if(estado.mario){
      document.getElementById('mario').style.backgroudImage = "url(mario2.png)";
    }
    else {
      document.getElementById('maria').style.backgroudImage = "url(mario1.png)";
    }

    if(estado.pokemon){
      document.getElementById('pokemon').style.backgroudImage = "url(pokemon2.png)";
    }
    else {
      document.getElementById('pokemon').style.backgroudImage = "url(pokemon1.png)";
    }

    if(estado.tlou){
      document.getElementById('tlou').style.backgroudImage = "url(tlou2.png)";
    }
    else {
      document.getElementById('tlou').style.backgroudImage = "url(tlou1.png)";
    }

    if(estado.oneshot){
      document.getElementById('ittwo').style.backgroudImage = "url(ittwo2.png)";
    }
    else {
      document.getElementById('ittwo').style.backgroudImage = "url(ittwo1.png)";
    }

  }
  xhttp.open("GET", "verificainteresse.php", true);
  xhttp.send();
}