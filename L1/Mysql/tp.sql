create table etudiant (
nom  varchar(100),
prenom varchar(100),
sex char(1),
naissance Date
);
----creation 
create table docteurs (
id_D int,
nom varchar(100),
prenom varchar(100)
);
create table visites(

);
create table prescriptions(

);
create table patients (

);
create table medicament(

);
insert into docteurs values (
    1,'Dupont','Pierre'
);
insert into docteurs values (
    2,'Durand', NULL
);
insert into docteurs values (
    3,'Masse', 'Jean'
);
create table animaux (
nom varchar(100),
maitre varchar (100),
espece varchar(100),
sexe char(1),
naissance date,
mort date
);
------insertion
insert into animaux values (
'Dogua',
'Lucas',
'Chat',
'm',
'2015-02-28',
NULL
);
insert into animaux values (
'Pandie',
'Ryan',
'Chienne',
'm',
'2020-2-22',
'2026-6-25'
)
insert into animaux values (
    'fang',
    'Benny',
    'Chien',
    'm',
    '1990-08-27',
    NULL
);
insert into animaux values (
    'Bowser',
    'Dianne',
    'Chien',
    'm',
    '1993-08-31',
    '1995-07-29'
);
insert into animaux values (
    'Puffball',
    'Diane',
    'Hamster',
    'f',
    '1999-03-30',
    NULL
);
-----modification 
update animaux set mort=NULL where nom="Pandie";
update animaux set nom='fluffy' where nom=" Bluffy";

------suppression
delete from animaux where nom ='Chrippy';

------fonction
select max(price) from shop;
----------somme
select sum(price) from shop;
-----------colonne
select count(dealer) from shop;
select count(*) from shop;
-----------moyenne
select from()
-----------distinct
select distinct ID,dealer from shop;
-----------tri
select * from shop order by price asc (or) desc
------------limit
select * from  shop order by price limit 3,1;
------------group 
select article, sum(price)from shop group by article;
------------changement de date 
curdate () and current_tme
------------dif entre date 
select datedif()
------------

create table shop(
    numCmd int,
    nomClient varchar(50),
    article varchar(50),
    Prix_unitaire int,
    quantite varchar(100),
    dateAChat date,
    Quartier varchar(100)
);


insert into shop values (
    3,
    'Pierre',
    'console',
    2000,
    '1',
    '2018-06-20',
    'Ivato'
);


-----RESUME
select<colonnes apoitra or function (M,m,avg)>from<source> group by<colonnes>where<condition>limit<ex:2>
-----RESUME


---1)
select * from shop order by dateAChat asc;
select * from  shop order by numCmd limit 6;

---2(Tsy misy valiny )
select * from shop where '2018-06-10'< dateAChat<'2019-06-15';

---3
select * from shop where Quartier='Analakely' or Quartier='Andoharanofotsy' and dateAChat<'2018-06-15';

---4
select max(Prix_unitaire) from shop;
select min(Prix_unitaire) from shop;

---5
select max(quantite) from shop;

---6
select avg(quantite) from shop;
select avg(Prix_unitaire) from shop ;

---7
select count(*) from shop;

---8
select sum(quantite) from shop where '2018-06-01'< dateAChat <'2018-06-30';

---9
select sum(Prix_unitaire) from shop where '2018-06-01'< dateAChat <'2018-06-30';

---10
select nomClient from shop;

---11 
select count(article) from shop;

---12
select article from shop;