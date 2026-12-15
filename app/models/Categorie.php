<?php

namespace app\models;

use Flight;

class Categorie
{
    public  static function liste_categories()
    {
        $pdo = Flight::db();
        $st = $pdo->query('SELECT * FROM categorie');
        return $st->fetchAll();
    }
}
