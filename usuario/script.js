function addInteresse(game, classBlock){
    //mudaImagem(classBlock);
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
      console.log('-->' + this.responseText);
      atualizaEstado();
    }
    xhttp.open("GET", "addinteresse.php?interesse=" + game, true);
    xhttp.send();    
}

function mudaImagem(classBlock){
  document.querySelector("."+classBlock).backgroundImage = "url(" + classBlock  + "2.png)";
}

function atualizaEstado(){
  const xhttp = new XMLHttpRequest();
  xhttp.onload = function() {
    let estado = JSON.parse(this.responseText);

    console.log("--> " + estado.minecraft);

    if(estado.minecraft){
      document.querySelector('.mine').style.backgroundImage = "url(../img/mine2.png)";
    }
    else {
      document.querySelector('.mine').style.backgroundImage = "url(../img/mine1.png)";
    }

    if(estado.oneshot){
      document.querySelector('.oneshot').style.backgroundImage = "url(../img/oneshot2.png)";
    }
    else {
      document.querySelector('.oneshot').style.backgroundImage = "url(../img/oneshot1.png)";
    }

    if(estado.thesims){
      document.querySelector('.thesims').style.backgroundImage = "url(../img/thesims2.png)";
    }
    else {
      document.querySelector('.thesims').style.backgroundImage = "url(../img/thesims1.png)";
    }

    if(estado.hollownight){
      document.querySelector('.hollowknight').style.backgroundImage = "url(../img/hollowknight2.png)";
    }
    else {
      document.querySelector('.hollowknight').style.backgroundImage = "url(../img/hollowknight1.png)";
    }

    if(estado.cuphead){
      document.querySelector('.cuphead').style.backgroundImage = "url(../img/cuphead2.png)";
    }
    else {
      document.querySelector('.cuphead').style.backgroundImage = "url(../img/cuphead1.png)";
    }

    if(estado.stardewvalley){
      document.querySelector('.stardewvalley').style.backgroundImage = "url(../img/stardewvalley2.png)";
    }
    else {
      document.querySelector('.stardewvalley').style.backgroundImage = "url(../img/stardewvalley1.png)";
    }

    if(estado.supermario){
      document.querySelector('.mario').style.backgroundImage = "url(../img/mario2.png)";
    }
    else {
      document.querySelector('.mario').style.backgroundImage = "url(../img/mario1.png)";
    }

    if(estado.pokemon){
      document.querySelector('.pokemon').style.backgroundImage = "url(../img/pokemon2.png)";
    }
    else {
      document.querySelector('.pokemon').style.backgroundImage = "url(../img/pokemon1.png)";
    }

    if(estado.tlou){
      document.querySelector('.tlou').style.backgroundImage = "url(../img/tlou2.png)";
    }
    else {
      document.querySelector('.tlou').style.backgroundImage = "url(../img/tlou1.png)";
    }

    if(estado.ittwo){
      document.querySelector('.ittwo').style.backgroundImage = "url(../img/ittwo2.png)";
    }
    else {
      document.querySelector('.ittwo').style.backgroundImage = "url(../img/ittwo1.png)";
    }

  }
  xhttp.open("GET", "verificainteresse.php", true);
  xhttp.send();
}