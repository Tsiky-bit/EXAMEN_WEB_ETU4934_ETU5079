create table CP(
num_etu int ,
moyenne_general int
);

insert into CP values 
(8,7),(2,11),(1,9),(10,5),(12,13)


insert into Note_Matiere values (8,'INF101',12),(8,'ART101',10),(8,'ORG101',10),(2,'INF101',13),(2,'ART101',9),(2,'ORG101',5),(1,'INF101',15),(1,'ART101',17),(1,'ORG101',10),(10,'INF101',12),(10,'ART101',1),(10,'ORG101',18);
select avg (Note) from Note_Matiere group by num_etu;
create  view vnotes as select NumETU ,avg(Note) as moyenneg from Note_matiere group by NumETU;