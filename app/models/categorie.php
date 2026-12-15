<?php 
namespace app\models;

use Flight;
use PDO;

class categorie 
{
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
    

    public function getListCategorie():array 
    {
        return $this->db->query('SELECT * FROM moto ')->fetchAll();

    }
    public static function parId($id)
    {
        $stmt = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}