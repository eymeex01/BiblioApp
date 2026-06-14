<?php

namespace App\Models;
use App\Models\Model;


class Categorie extends Model {
    protected int $id;
    protected string $nom;

    public function __construct()
    {
        $this->table = "categories";
    }

    public function getId():int{
        return $this->id;
    }
    public function getNom():string{
        return $this->nom;
    }
    

    public function setId(int $id){
        $this->id = $id;
    }
    public function setNom(string $nom){
        $this->nom = $nom;
    }
    
}
