const note = [12,8,15,10,17,9];

console.log(note.length);
console.log(note.length -1 );

note.push(14);//mapiditra [farany]
note.unshift(12);    //mapiditra [0]

console.log(note);


let somme =0;

for(const note1 of note) {
    somme = somme + note1;
}
console.log(somme);

let moyenne = somme / note.length;  
console.log(moyenne);



const note10 = note.filter (p => p > 10 );
console.log (note10);

const trouver = note.find (p => p === 17 );
console.log(trouver);


