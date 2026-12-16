<?php 
if ($bdd = mysqli_connect('localhost' , 'root' , '', 'shop'))
{
    echo "Connexion Reussi";
}
else
{
echo"Erreur";
}

$resulat = mysqli_query($bdd, 'select * from shop');
while ($donnees = mysql_fetch_assoc($resulat))
{
    echo $donnees['nomClient'];
    echo ' ';
    echo $donnees['article'];
    echo '<br />';
}
mysql_free_result($resulat);
?>