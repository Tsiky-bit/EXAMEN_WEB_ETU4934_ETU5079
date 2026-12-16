const pays = '[{ "nom": "Madagascar", "capitale": "Antananarivo", "superficie": 596000, "population": 29611714, "drapeau": "https://flagcdn.com/w320/mg.png", "code": "MG" }, { "nom": "Suisse", "capitale": "Berne", "superficie": 41285, "population": 8703000, "drapeau": "https://flagcdn.com/w320/ch.png", "code": "CH" }, { "nom": "France", "capitale": "Paris", "superficie": 551695, "population": 68042591, "drapeau": "https://flagcdn.com/w320/fr.png", "code": "FR" }, { "nom": "Canada", "capitale": "Ottawa", "superficie": 9984670, "population": 38250000, "drapeau": "https://flagcdn.com/w320/ca.png", "code": "CA" }, { "nom": "Japon", "capitale": "Tokyo", "superficie": 377975, "population": 125502000, "drapeau": "https://flagcdn.com/w320/jp.png", "code": "JP" }, { "nom": "Brésil", "capitale": "Brasilia", "superficie": 8515767, "population": 214300000, "drapeau": "https://flagcdn.com/w320/br.png", "code": "BR" }, { "nom": "Australie", "capitale": "Canberra", "superficie": 7692024, "population": 25688079, "drapeau": "https://flagcdn.com/w320/au.png", "code": "AU" }, { "nom": "Allemagne", "capitale": "Berlin", "superficie": 357022, "population": 83200000, "drapeau": "https://flagcdn.com/w320/de.png", "code": "DE" }, { "nom": "Italie", "capitale": "Rome", "superficie": 301340, "population": 59109000, "drapeau": "https://flagcdn.com/w320/it.png", "code": "IT" }, { "nom": "Espagne", "capitale": "Madrid", "superficie": 505990, "population": 47432805, "drapeau": "https://flagcdn.com/w320/es.png", "code": "ES" }, { "nom": "Argentine", "capitale": "Buenos Aires", "superficie": 2780400, "population": 45809216, "drapeau": "https://flagcdn.com/w320/ar.png", "code": "AR" }, { "nom": "Inde", "capitale": "New Delhi", "superficie": 3287263, "population": 1408040000, "drapeau": "https://flagcdn.com/w320/in.png", "code": "IN" }, { "nom": "Chine", "capitale": "Pékin", "superficie": 9596961, "population": 1412000000, "drapeau": "https://flagcdn.com/w320/cn.png", "code": "CN" }, { "nom": "Mexique", "capitale": "Mexico", "superficie": 1964375, "population": 126014024, "drapeau": "https://flagcdn.com/w320/mx.png", "code": "MX" }, { "nom": "Sénégal", "capitale": "Dakar", "superficie": 196722, "population": 16887720, "drapeau": "https://flagcdn.com/w320/sn.png", "code": "SN" }, { "nom": "Maroc", "capitale": "Rabat", "superficie": 446550, "population": 37084538, "drapeau": "https://flagcdn.com/w320/ma.png", "code": "MA" }, { "nom": "Égypte", "capitale": "Le Caire", "superficie": 1002450, "population": 104258327, "drapeau": "https://flagcdn.com/w320/eg.png", "code": "EG" }, { "nom": "Thaïlande", "capitale": "Bangkok", "superficie": 513120, "population": 69950850, "drapeau": "https://flagcdn.com/w320/th.png", "code": "TH" }, { "nom": "Norvège", "capitale": "Oslo", "superficie": 385207, "population": 5408320, "drapeau": "https://flagcdn.com/w320/no.png", "code": "NO" }, { "nom": "Afrique du Sud", "capitale": "Pretoria", "superficie": 1221037, "population": 60041996, "drapeau": "https://flagcdn.com/w320/za.png", "code": "ZA" }]';
const jsonPays = JSON.parse(pays);

console.log(jsonPays.length);
console.log("Nom : " + jsonPays[0].nom);

function afficherPays () {
    for (let i=0; i<jsonPays.length; i++) {
console.log("Nom : " + jsonPays[i].nom + " , Capitale : " + jsonPays[i].capitale + " , Superficie: " + jsonPays[i].superficie);
    }
}
const btn1 = document.getElementById("btn1");
btn1.addEventListener("click",afficherPays);
btn1.addEventListener("click",afficherTable);

function afficherTable () { 
    for(let i=0; i<jsonPays.length; i++) {

        const tr = document.createElement('tr');
        const td1 = document.createElement('td');
        td1.textContent = jsonPays[i].nom
        tr.appendChild(td1);
        
        const td2 = document.createElement('td');
        td2.textContent = jsonPays[i].capitale;
        tr.appendChild(td2);
        
        const td3 = document.createElement('td');
        td3.textContent = jsonPays[i].superficie;
        tr.appendChild(td3);

        const td4 = document.createElement('td');
        td4.textContent = jsonPays[i].population;
        tr.appendChild(td4);

        const td5 = document.createElement('td');
        td5.innerHTML = `<img src="${jsonPays[i].drapeau}" alt="Drapeau" width="50">`;
        tr.appendChild(td5);

        const td6 = document.createElement('td');
        td6.textContent = jsonPays[i].code; 
        tr.appendChild(td6);
        
        const zone = document.getElementById("zone");
        zone.appendChild(tr);
    }
}
    
const btn2 = document.getElementById("btn2");
btn2.addEventListener("click",paysAleatoire);

function paysAleatoire () {
    let i = Math.floor(Math.random() * jsonPays.length);
    const tr = document.createElement('tr');
    const td1 = document.createElement('td');
    td1.textContent = jsonPays[i].nom
    tr.appendChild(td1);
    
    const td2 = document.createElement('td');
    td2.textContent = jsonPays[i].capitale;
    tr.appendChild(td2);
    
    const td3 = document.createElement('td');
    td3.textContent = jsonPays[i].superficie;
    tr.appendChild(td3);

    const td4 = document.createElement('td');
    td4.textContent = jsonPays[i].population;
    tr.appendChild(td4);

    const td5 = document.createElement('td');
    td5.innerHTML = `<img src="${jsonPays[i].drapeau}" alt="Drapeau" width="50">`;
    tr.appendChild(td5);

    const td6 = document.createElement('td');
    td6.textContent = jsonPays[i].code; 
    tr.appendChild(td6);
    
    const zone1 = document.getElementById("zone1");
    zone1.appendChild(tr);
}