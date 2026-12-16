create table categorie (
    id int auto_increment Primary key,
    nom varchar(50) not null
);

create table livre (
    id int auto_increment primary key ,
    titre varchar(50) not null,
    id_categories int 
);

create table emprunt(
    id int auto_increment primary key ,
    id_lecteur int,
    id_livre int,
    date_emprunt date
);

insert into categorie(nom) values ('Roman'), ('Science'), ('Histoire');

insert into livre (titre, id_categories) values
('Le petit Prince', 1),
('Une breve histoire de temps', 2),
('Les miserables' , 1 );

insert into lecteur(nom) values ('Alice') ,('Bob');

insert into emprunt(id_lecteur, id_livre ,date_emprunt) values (1,1,'2025-04-10') , (2,2,'2025-04-11');

create view v_emprunt_lib_complet as 
select 
e.id as id_emprunt,
l.nom as lecteur,
lv.titre as livre,
c.nom as categorie, 
e.date_emprunt
from emprunt e
join lecteur l on e.id_lecteur = l.id
join livre lv on e.id_livre = lv.id
join categorie c on lv.id_categories = c.id;

alter table livre
add constraint fk_livre_categorie
foreign key (id_categories)
references categorie(id)

alter table emprunt
add constraint fk_emprunt_lecteur
foreign key (id_lecteur)
references lecteur(id) //

alter table emprunt
add constraint fk_emprunt_livre
foreign key (id_livre)
references livre(id)