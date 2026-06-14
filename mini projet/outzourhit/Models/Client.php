<?php

namespace App\Models;

use App\Models\Model;

class Client extends Model {

    protected int $id;
    protected string $nom;
    protected string $telephone;
    protected string $adresse;

    public function __construct()
    {
        $this->table = "clients";
    }

    public function getId():int{
        return $this->id;
    }

    public function getNom():string{
        return $this->nom;
    }

    public function getTelephone():string{
        return $this->telephone;
    }

    public function getAdresse():string{
        return $this->adresse;
    }

    public function setId(int $id){
        $this->id = $id;
    }

    public function setNom(string $nom){
        $this->nom = $nom;
    }

    public function setTelephone(string $telephone){
        $this->telephone = $telephone;
    }

    public function setAdresse(string $adresse){
        $this->adresse = $adresse;
    }
    public function rechercher($motCle)
{
    $sql = "
        SELECT *
        FROM clients
        WHERE nom LIKE ?
        OR telephone LIKE ?
    ";

    return $this->requette(
        $sql,
        ["%$motCle%", "%$motCle%"]
    )->fetchAll();
}
}