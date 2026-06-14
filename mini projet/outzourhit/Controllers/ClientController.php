<?php

namespace App\Controllers;

use App\Models\Client;

class ClientController extends Controller {

    public function index(){

    $model = new Client();

    $titre = "Liste des Clients";

    if(!empty($_GET['search'])){

       $clients = $model->rechercher($_GET['search']);

    }else{

        $clients = $model->findAll();

    }

    $this->render("client/index", compact('titre', 'clients'));
}

    public function add(){

        $titre = "Nouveau Client";

        $this->render("client/add", compact('titre'));
    }

    public function ajouter(){

        $model = new Client();

        $model->setNom($_POST['nom']);
        $model->setTelephone($_POST['telephone']);
        $model->setAdresse($_POST['adresse']);

        $model->create();

        header("Location: ".URL."client/index");
    }

    public function edit($id){

        $model = new Client();

        $model->setId((int)$id);

        $client = $model->findById();

        $titre = "Modifier Client";

        $this->render("client/edit", compact('titre', 'client'));
    }

    public function modifier(){

        $model = new Client();

        $model->setId((int)$_POST['id']);

        $model->setNom($_POST['nom']);
        $model->setTelephone($_POST['telephone']);
        $model->setAdresse($_POST['adresse']);

        $model->update();

        header("Location: ".URL."client/index");
    }

    public function delete($id){

        $model = new Client();

        $model->setId((int)$id);

        $model->delete();

        header("Location: ".URL."client/index");
    }
}