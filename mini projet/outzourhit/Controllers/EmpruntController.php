<?php

namespace App\Controllers;

use App\Models\Emprunt;
use App\Models\Client;
use App\Models\Livre;

class EmpruntController extends Controller {

    public function add(){

        $titre = "Nouvel Emprunt";

        $clientModel = new Client();
        $livreModel  = new Livre();

        $clients = $clientModel->findAll();
        
        $livres  = $livreModel->findDisponibles();

        $this->render("emprunt/add",
            compact('titre', 'clients', 'livres'));
    }

    public function ajouter(){

        $model = new Emprunt();

        $dateEmprunt = $_POST['dateEmprunt'];
        
        $dateRetourPrevue = !empty($_POST['dateRetourPrevue'])
            ? $_POST['dateRetourPrevue']
            : date('Y-m-d', strtotime($dateEmprunt . ' +14 days'));

        $model->setClientId((int)$_POST['client_id']);
        $model->setLivreId((int)$_POST['livre_id']);
        $model->setDateEmprunt($dateEmprunt);
        $model->setDateRetourPrevue($dateRetourPrevue);
        $model->setStatut("EN_COURS");
        

        $model->create();

        header("Location: ".URL."emprunt/index");
    }

    public function retour($id){

        $sql = "UPDATE emprunts
                SET statut = 'RETOURNE',
                dateRetourEffective = CURDATE()
                WHERE id = ? AND statut = 'EN_COURS'";

        $model = new Emprunt();
        $model->requette($sql, [(int)$id]);

      
        $ref = $_SERVER['HTTP_REFERER'] ?? URL.'emprunt/index';
        header("Location: $ref");
    }
    public function index(){
    $model = new Emprunt();
    $titre = "Liste des Emprunts";
    if(!empty($_GET['search'])){
        $emprunts = $model->rechercher($_GET['search']);
    }else{
        $emprunts = $model->findAll();
    }
    $this->render("emprunt/index", compact('titre', 'emprunts'));
}

public function encours(){
    $model = new Emprunt();
    $titre = "Emprunts en cours";
    if(!empty($_GET['search'])){
        $emprunts = $model->rechercher($_GET['search'], 'EN_COURS');
    }else{
        $emprunts = $model->findEnCours();
    }
    $this->render("emprunt/index", compact('titre', 'emprunts'));
}

public function historique(){
    $model = new Emprunt();
    $titre = "Historique des Emprunts";
    if(!empty($_GET['search'])){
        $emprunts = $model->rechercher($_GET['search'], 'RETOURNE');
    }else{
        $emprunts = $model->findRetournes();
    }
    $this->render("emprunt/index", compact('titre', 'emprunts'));
}

public function client($id){

    $model = new Emprunt();
    $clientModel = new Client();

    $clientModel->setId((int)$id);
    $client = $clientModel->findById();

    $titre = "Emprunts de ".$client['nom'];

    $emprunts = $model->findByClient((int)$id);

    $this->render("emprunt/index",
        compact('titre', 'emprunts'));
}
}