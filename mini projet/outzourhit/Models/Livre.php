<?php

namespace App\Models;
use App\Models\Model;


class Livre extends Model {
    protected int $id;
    protected string $titre;
    protected int $nbrePages;
    protected int $idCategorie;
    
    public function __construct()
    {
        $this->table = "livres";
    }

    public function getId():int{
        return $this->id;
    }
    public function getTitre():string{
        return $this->titre;
    }
    public function getNbrePages():int{
        return $this->nbrePages;
    }
    public function getIdCategorie():int{
        return $this->idCategorie;
    }

    public function setId(int $id){
        $this->id = $id;
    }
    public function setTitre(string $titre){
        $this->titre = $titre;
    }
    public function setNbrePages(int $nbrePages){
        $this->nbrePages = $nbrePages;
    }
    public function setIdCategorie(int $idCategorie){
        $this->idCategorie = $idCategorie;
    }

    public function findAll()
    {
        $sql = "SELECT l.id , l.titre, l.nbrePages, l.idCategorie, c.nom FROM livres l ";
        $sql = $sql . " INNER JOIN categories c ON l.idCategorie = c.id";
        return $this->requette($sql, [])->fetchAll();
    }

    /**
     * Return only books not currently borrowed (no EN_COURS emprunt)
     */
    public function findDisponibles()
    {
        $sql = "SELECT l.id, l.titre, l.nbrePages, l.idCategorie, c.nom
                FROM livres l
                INNER JOIN categories c ON l.idCategorie = c.id
                WHERE l.id NOT IN (
                    SELECT livre_id FROM emprunts WHERE statut = 'EN_COURS'
                )";
        return $this->requette($sql, [])->fetchAll();
    }
}
