const taches = document.querySelectorAll(".tache");
taches.forEach ((Element,i) => {
    Element.textContent =(i+1+"-"+Element.textContent)
})

taches.forEach ((Element) => {
    Element.addEventListener("click",() => {
        Element.classList.togsagle("terminee");
const nb = document.querySelectorAll(".terminee").length;
info.textContent= nb +"tache terminee";
    })

})

const titre = document.getElementById("titre");
titre.style.backgroundColor = "yellow";
titre.style.fontSize = 40;
titre.textContent ="Mes taches du jours";

const info = document.getElementById("info");
info.classList.add("modif");





const li = document.createElement("li");
li.textContent = "Tâche fantôme";
document.getElementById("liste").appendChild(li);
console.log(li);

let lien = document.getElementById("lien");
lien.setAttribute("href", "https://developer.mozilla.org");

function oneclick (){
const body = document.body;
body.classList.toggle("sombre");

}
document.getElementById("theme").addEventListener("click", oneclick);

