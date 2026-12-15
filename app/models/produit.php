<?php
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
