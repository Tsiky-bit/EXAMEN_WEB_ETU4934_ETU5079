let employes = new Array() ;
function oneclick (){
    const click = document.getElementById("btn");
    afficher();
    ajouter();
    
}

function ajouter(){
let nom =document.getElementById("nom");
let salaire = document.getElementById("salaire");
let affichage = document.getElementById("affichage");
employes.push(nom.value);
}

function afficher(){
    let nom = document.getElementById("nom");
    let salaire = document.getElementById("salaire");
    let affichage = document.getElementById("affichage");
    for (let i = 0 ; i < employes.length; i ++){
    affichage.innerHTML+="<tr><td>" + employes [i] + "</td></tr>";
    
    employes[i]="";
    }
}







document.getElementById("btn"),addEventListener("click",oneclick);