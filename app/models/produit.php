<?php 
namespace app\models;
use app\models;
use flight;

class produit
{
    function produits_par_categorie($idCategorie)
{
    $stmt = Flight::db()->prepare(
        'SELECT id, nom, prix, description, note, photo
         FROM produit
         WHERE categorie_id = :cat'
    );
    $stmt->execute([':cat' => $idCategorie]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function categorie_par_id($id)
{
    $stmt = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}
