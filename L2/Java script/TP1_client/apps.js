let list = new Array();

function oneclick (){
    const click = document.getElementById("btn");
    ajouter();
    afficher();
    
}


function afficher(){
    let nom = document.getElementById("nom");
    let affichage = document.getElementById("affichage");
    for (let i = 0 ; i < list.length; i ++){
    affichage.innerHTML+="<tr><td>" + list[i] + "</td></tr>";
    
    list[i]="";
    }
}

function ajouter(){
let nom =document.getElementById("nom");
let affichage = document.getElementById("affichage");
list.push(nom.value);
}
document.getElementById("btn"),addEventListener("click",oneclick);
