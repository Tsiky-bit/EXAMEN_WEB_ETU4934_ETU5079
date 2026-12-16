create table Etudiant(
    numero int primary key,
    nom varchar(100),
    date_de_naissance date,
    Ville_de_naissance varchar(100) 
);
create table Inscription(
    Etudiant_numero int primary key,
    code_cours int,
    date_inscription date
);
create table Cours(
    code_cours int,
    Titre_cours varchar(100)
);