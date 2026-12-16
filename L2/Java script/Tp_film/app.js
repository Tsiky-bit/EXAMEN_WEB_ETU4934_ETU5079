const film = '{"titre":"Breaking Bad","annee":"2008","realisateur":"Vince Gilligan"}';
const filmData = JSON.parse(film);
console.log(filmData.titre);
console.log(filmData.annee);
console.log(filmData.realisateur);
