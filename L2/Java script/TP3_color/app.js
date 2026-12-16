function oneclick(){
    const click = document.getElementById("btn");
    changement();
}
function changement(){
    const titre = document.getElementById("titre");
    const paragraphe = document.getElementById("paragraphe");
    const lien = document.getElementById("lien");
    lien.setAttribute("href", "https://www.google.com");
    lien.textContent="Aller sur Google";
    titre.textContent="titre modifie avec Java Script";
    paragraphe.style.color ="blue";
    paragraphe.style.fontSize="20px";
    paragraphe.classList.add("rouge");

}

document.getElementById("btn"),addEventListener("click", oneclick); 