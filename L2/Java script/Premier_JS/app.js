let a = 10;
let b = 5;
while (a < b) {
console.log("dans while");
}
do {
console.log("dans do...while");
} while (a < b);

//A7
let n = 0;
function compter(n) {

n = n + 1;
console.log(n);
}
compter(0);
compter(1);
compter(2);

//A8
for (let i = 1; i <= 4; i++) {
if (i % 2 === 0) {
console.log(i + " est pair");
} else {
console.log(i + " est impair");
}
}

//A9
let resultat = "";
for (let i = 1; i <= 3; i++) {
resultat += i +"-";
}
console.log(resultat);

//A10


//A11
//A12
//A13


//B1
var nbrc = 0;


function onebuttonclick(){
    const nbr = document.getElementById ("nbrclick");
    if (nbrc < 10 ){
        nbrc = nbrc + 1 ;
    }
    else {
        modifbtn();
    }
    
    nbr.innerHTML = nbrc;
    modifbtn();
    modicouleur();
    multiplication ();
}

function modiftitre(){
 const titre = document.getElementById("titre");
    titre.innerHTML =("Titre Modifie");
    titre.style.color="blue";
    titre.style.fontSize = "20px"; 
}

function modifbtn (){
    const boutton = document.getElementById("btn");
    if (nbrc < 10){
boutton.innerHTML= "Cliquez";
    }
    else {
        boutton.innerHTML="Ca suffit !";
    }
    
}

function modicouleur() {
    const titre = document.getElementById("titre");
    if (nbrc % 2 === 0){
        titre.style.color="green";
    }
    else {
        titre.style.color="red";
    }
}

function multiplication () {
    const multi = document.getElementById("zone");
    for (let n = 0 ; n<= 10 ; n++){
        multi.innerHTML +=  7+"*"+n +"=" + 7 * n;
    }
}
document.getElementById("btn"),addEventListener("click", onebuttonclick);