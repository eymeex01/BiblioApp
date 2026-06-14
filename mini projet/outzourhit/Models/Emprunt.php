<?php

namespace App\Models;

use App\Models\Model;

class Emprunt extends Model {

    protected int $id;

    protected int $client_id;

    protected int $livre_id;

    protected string $dateEmprunt;

    protected string $dateRetourPrevue;

    protected string $dateRetourEffective;

    protected string $statut;

    public function __construct()
    {
        $this->table = "emprunts";
    }

    public function setId(int $id){
        $this->id = $id;
    }

    public function setClientId(int $client_id){
        $this->client_id = $client_id;
    }

    public function setLivreId(int $livre_id){
        $this->livre_id = $livre_id;
    }

    public function setDateEmprunt(string $dateEmprunt){
        $this->dateEmprunt = $dateEmprunt;
    }

    public function setDateRetourPrevue(string $dateRetourPrevue){
        $this->dateRetourPrevue = $dateRetourPrevue;
    }

    public function setDateRetourEffective(string $dateRetourEffective){
        $this->dateRetourEffective = $dateRetourEffective;
    }

    public function setStatut(string $statut){
        $this->statut = $statut;
    }

    public function findAll()
    {
        $sql = "SELECT e.*, c.nom, l.titre
                FROM emprunts e
                INNER JOIN clients c
                ON e.client_id = c.id
                INNER JOIN livres l
                ON e.livre_id = l.id";

        return $this->requette($sql, [])->fetchAll();
    }
    public function findEnCours()
{
    $sql = "SELECT e.*, c.nom, l.titre
            FROM emprunts e
            INNER JOIN clients c ON e.client_id = c.id
            INNER JOIN livres l ON e.livre_id = l.id
            WHERE e.statut = 'EN_COURS'";

    return $this->requette($sql, [])->fetchAll();
}

public function findRetournes()
{
    $sql = "SELECT e.*, c.nom, l.titre
            FROM emprunts e
            INNER JOIN clients c ON e.client_id = c.id
            INNER JOIN livres l ON e.livre_id = l.id
            WHERE e.statut = 'RETOURNE'";

    return $this->requette($sql, [])->fetchAll();
}

public function findByClient(int $clientId)
{
    $sql = "SELECT e.*, c.nom, l.titre
            FROM emprunts e
            INNER JOIN clients c ON e.client_id = c.id
            INNER JOIN livres l ON e.livre_id = l.id
            WHERE e.client_id = ?";

    return $this->requette($sql, [$clientId])->fetchAll();
}
public function rechercher(string $motCle, string $statut = '')
{
    $sql = "SELECT e.*, c.nom, l.titre
            FROM emprunts e
            INNER JOIN clients c ON e.client_id = c.id
            INNER JOIN livres l ON e.livre_id = l.id
            WHERE (c.nom LIKE ? OR l.titre LIKE ?)";

    $params = ["%$motCle%", "%$motCle%"];

    if(!empty($statut)){
        $sql .= " AND e.statut = ?";
        $params[] = $statut;
    }

    return $this->requette($sql, $params)->fetchAll();
}
}