<?php
namespace app\models;

use Flight;
use PDO;

class produit
{
    public static function tous()
    {
        return Flight::db()
            ->query('SELECT id, nom, prix, description, note, photo FROM produit')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function parCategorie($idCategorie)
    {
        $stmt = Flight::db()->prepare(
            'SELECT id, nom, prix, description, note, photo
             FROM produit
             WHERE categorie_id = :cat'
        );
        $stmt->execute([':cat' => $idCategorie]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function fiche($id)
    {
        $stmt = Flight::db()->prepare(
            'SELECT id, nom, prix, description, note, photo, categorie_id
             FROM produit
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
