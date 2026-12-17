<?php

namespace app\models;

function liste_categories()
{
    global $db;
    $stmt = $db->prepare('SELECT * FROM categorie ORDER BY id');
    $stmt->execute();
    return $stmt->fetchAll();
}

function categorie_par_id($id)
{
    global $db;
    $stmt = $db->prepare('SELECT * FROM categorie WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}
