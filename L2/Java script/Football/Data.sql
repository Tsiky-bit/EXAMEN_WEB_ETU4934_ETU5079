Create table equipe (
    id_equipe Number Primary key,
    nom_equipe varchar2(50) not null,
    promotion varchar2(10) not null,
    poule char(1)not null
);

insert into equipe(id_equipe,nom_equipe,promotion,poule) values(1,'L1 Tigres','L1','A');
insert into equipe(id_equipe,nom_equipe,promotion,poule) values(2,'L2 Tigres','L2','A');
insert into equipe(id_equipe,nom_equipe,promotion,poule) values(3,'L3 Tigres','L3','A');
insert into equipe(id_equipe,nom_equipe,promotion,poule) values(4,'M1 Tigres','M1','A');

create table resultat (
    id_joueur number Primary key,
    Match_Date varchar2(50) not null, 
    equipe_1_id number not null,
    equipe_2_id number not null,
    score_1 number not null,
    score_2 number not null
);

insert into resultat(id_joueur,Match_Date,equipe_1_id,equipe_2_id,score_1,score_2) values(1,'08-nov',1,2,3,0);
insert into resultat(id_joueur,Match_Date,equipe_1_id,equipe_2_id,score_1,score_2) values(2,'08-nov',1,3,0,0);
insert into resultat(id_joueur,Match_Date,equipe_1_id,equipe_2_id,score_1,score_2) values(3,'08-nov',3,2,1,3);

select id_joueur,Match_Date,equipe_1_id,equipe_2_id,score_1,score_2,case 
when score_1 > score_2 then 3
when score_1 = score_2 then 1
else 0
end as point_1
from resultat;

column Match_Date format A12;
column id_joueur format 9999;
column equipe_1_id format 999999;
column equipe_2_id format 999999;
column score_1 format 999;
column score_2 format 999;
column point_1 format 999;

select id_joueur,Match_Date,equipe_1_id,equipe_2_id,score_1,score_2,case 
when score_1 < score_2 then 3
when score_1 = score_2 then 1
else 0
end as point_2
from resultat;


create or replace view v_equipe_point_details as 
select 
equipe_1_id as equipe_id,
case 
when score_1 > score_2 then 3
when score_1 = score_2 then 1
else 0
end as point 
from resultat
union all
select 
equipe_2_id as equipe_id,
case 
when score_1 < score_2 then 3
when score_1 = score_2 then 1
else 0
end as point 
from resultat;

create or replace view v_equipe_point as 
select 
equipe_id,
sum(point) as point,
count(*) as MJ
from v_equipe_point_details
group by equipe_id
order by equipe_id;

select * from v_equipe_point_details;
select * from v_equipe_point;

create or replace view v_equipe_but_details as 
select
equipe_1_id as equipe_id,
score_1 as but,
score_2 as but_contre 
from resultat
union all
select
equipe_2_id as equipe_id,
score_2 as but,
score_1 as but_contre 
from resultat;

create or replace view V_equipe_but as 
select 
equipe_id,
sum(but) as but,
sum(but_contre) as but_contre
from v_equipe_but_details 
group by equipe_id
order by equipe_id;

create or replace view v_classement as 
select e.id_equipe as equipe_id,
e.nom_equipe,
coalesce(b.but_contre,0) as but_contre,
coalesce(p.point,0) as point
from equipe e
left join v_equipe_point p on e.id_equipe=p.equipe_id
left join V_equipe_but b on e.id_equipe = b.equipe_id
order by p.point;


column equipe_id format 999;
column nom_equipe format 999;
column but_contre format 999;
column point format 999;
