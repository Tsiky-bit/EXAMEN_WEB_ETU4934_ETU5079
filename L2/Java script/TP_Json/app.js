const employeJson = '[{"id":1,"name":"Jean","salaire":3000},{"id":2,"name":"Mark","salaire":2500}]';
const jsonData = JSON.parse(employeJson);

const tr = document.createElement('tr');
const td1 = document.createElement('td');
td1.textContent = jsonData[1].id;
tr.appendChild(td1);

const td2 = document.createElement('td');
td2.textContent = jsonData[1].name;
tr.appendChild(td2);

const td3 = document.createElement('td');
td3.textContent = jsonData[1].salaire;
tr.appendChild(td3);

const conteneur = document.getElementById("conteneur");
conteneur.appendChild(tr);


function createJson () {
    const jsonText = document.createElement('p');
    jsonText.textContent = employeJson;
    const zone = document.getElementById("zone");
    zone.appendChild(jsonText);
}

const bouton = document.getElementById("btn");
bouton.addEventListener("click",createJson);


const coursJson = '{"intitule" : "Web","enseignant" : "Mr Rojo","etudiants" : [{"id":1,"name":"Jean","note":19},{"id":2,"name":"Mark","note":17},{"id":3,"name":"Lucie","note":14},{"id":4,"name":"Ryan","note":16}]}'
const coursJsonData = JSON.parse(coursJson);

//Niveau 3
function calculerMoyenne() {
    let somme =0;
    for (let i=0; i<coursJsonData.etudiants.length; i++) {
        somme = somme + coursJsonData.etudiants[i].note;
    }
    const textSomme = document.createElement('p');
    textSomme.textContent = "Somme = "+ somme;    
    cours.appendChild(textSomme);

console.log("Somme = " + somme);
}
bouton.addEventListener("click",calculerMoyenne);

const nomCours = document.createElement('p');
nomCours.textContent = "Cours : " + coursJsonData.intitule;

const nomProf = document.createElement('p');
nomProf.textContent = "Prof: " + coursJsonData.enseignant;

const cours1 = document.getElementById("cours1");
cours1.appendChild(nomCours);
cours1.appendChild(nomProf);


for(let i=0; i<coursJsonData.etudiants.length; i++) {

const tr2 = document.createElement('tr');
const td4 = document.createElement('td');
td4.textContent = coursJsonData.etudiants[i].id;
tr2.appendChild(td4);

const td5 = document.createElement('td');
td5.textContent = coursJsonData.etudiants[i].name;
tr2.appendChild(td5);

const td6 = document.createElement('td');
td6.textContent = coursJsonData.etudiants[i].note;
tr2.appendChild(td6);

console.log(coursJsonData.etudiants[i].id);
console.log(coursJsonData.etudiants[i].name);
console.log(coursJsonData.etudiants[i].note);

const cours = document.getElementById("cours");
cours.appendChild(tr2);

}

