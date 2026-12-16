const btnLancer = document.getElementById('btnLancer');
const divResultat = document.getElementById('resultat');

btnLancer.addEventListener('click', () => {
  // Générer deux dés entre 1 et 6
  const de1 = Math.floor(Math.random() * 6) + 1;
  const de2 = Math.floor(Math.random() * 6) + 1;
  const somme = de1 + de2;

  // Affichage du résultat
  let message = `${de1} + ${de2} = ${somme}`;

  if (de1 === de2) {
    message += ' Double !';
  }

  divResultat.textContent = message;
});
