<?php 
namespace app\models;
use app\models;
use flight;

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
}