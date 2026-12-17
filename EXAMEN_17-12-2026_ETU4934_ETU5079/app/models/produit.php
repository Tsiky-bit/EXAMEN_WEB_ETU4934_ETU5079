<?php

namespace app\models;

function tous_les_produits()
{
    global $db;
    $stmt = $db->prepare('
        SELECT p.*, c.nom AS categorie_nom
        FROM produit p
        LEFT JOIN categorie c ON p.categorie_id = c.id
        ORDER BY p.id
    ');
    $stmt->execute();
    return $stmt->fetchAll();
}

function produits_par_categorie($idCategorie)
{
    global $db;
    $stmt = $db->prepare('
        SELECT p.*, c.nom AS categorie_nom
        FROM produit p
        LEFT JOIN categorie c ON p.categorie_id = c.id
        WHERE p.categorie_id = ?
        ORDER BY p.id
    ');
    $stmt->execute([$idCategorie]);
    return $stmt->fetchAll();
}

function derniers_produits($idCategorie, $limite)
{
    global $db;
    $stmt = $db->prepare('
        SELECT p.*, c.nom AS categorie_nom
        FROM produit p
        LEFT JOIN categorie c ON p.categorie_id = c.id
        WHERE p.categorie_id = ?
        ORDER BY p.id DESC
        LIMIT ?
    ');
    $stmt->execute([$idCategorie, $limite]);
    return $stmt->fetchAll();
}

function fiche_produit($id)
{
    global $db;
    $stmt = $db->prepare('
        SELECT p.*, c.nom AS categorie_nom
        FROM produit p
        LEFT JOIN categorie c ON p.categorie_id = c.id
        WHERE p.id = ?
    ');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function produits_similaires($id, $categorieId, $limite)
{
    global $db;
    $stmt = $db->prepare('
        SELECT p.*, c.nom AS categorie_nom
        FROM produit p
        LEFT JOIN categorie c ON p.categorie_id = c.id
        WHERE p.id != ?
        ORDER BY (p.categorie_id = ?) DESC, p.id DESC
        LIMIT ?
    ');
    $stmt->execute([$id, $categorieId, $limite]);
    return $stmt->fetchAll();
}
