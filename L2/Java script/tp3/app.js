const employee = {
    nom: [],
    salaire: []
};
function tableau() {
    const resultat = document.getElementById("resultat");
    for(let i = 0; i < employee.nom.length; i++) {
        console.log(i + ": " + employee.nom[i]);
        resultat.innerHTML += i + ": " + employee.nom[i] + "<br>";
    }
    for(let i = 0; i < employee.salaire.length; i++) {
        console.log(i + ": " + employee.salaire[i]);
        resultat.innerHTML += i + ": " + employee.salaire[i] + "<br>";
    }
}
function ajouter() {
    const nom = document.getElementById("nom").value;
    const salaire = document.getElementById("salaire").value;
    if(nom !== "" && salaire !== "") {
        employee.nom.push(nom);
        employee.salaire.push(salaire);
        tableau();
    }
}
document.getElementById("btn").addEventListener("click", ajouter);
