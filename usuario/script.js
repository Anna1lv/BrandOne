function addInteresse(game){
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
      console.log('-->' + this.responseText);
    }
    xhttp.open("GET", "addinteresse.php?interesse=" + game, true);
    xhttp.send();
}