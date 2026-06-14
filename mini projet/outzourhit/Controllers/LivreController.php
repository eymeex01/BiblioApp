<?php

namespace App\Controllers;

use App\Models\Categorie;
use App\Models\Livre;
class LivreController  extends Controller{
    public function index(){
        $model = new Livre();
        $titre = "Liste des Livres";
        $livres = $model->findAll();
        $this->render("livre/index", compact('titre', 'livres'));        
    }

    public function add(){
        $titre = "Nouveau Livre";
        $model = new Categorie();
        $categories = $model->findAll();
        $this->render("livre/add", compact('titre','categories'));        
    }

    public function ajouter(){
        $model = new Livre();
        $model->setTitre($_POST['titre']);
        $model->setNbrePages(!empty($_POST['nbrePages']) ? (int)$_POST['nbrePages'] : 0);
        $model->setIdCategorie((int)$_POST['idCategorie']);
        $model->create();
        header("Location: ".URL."livre/index");
    }

    public function edit($id){
        $model = new Livre();
        $model->setId((int)$id);
        $livre = $model->findById();
         $model2 = new Categorie();
        $categories = $model2->findAll();
        $titre = "Mise à jour d'un livre";
        $this->render("livre/edit", compact('titre', 'livre', 'categories'));        
    }

    public function modifier(){
        $model = new Livre();
        $model->setId((int)$_POST['id']);
        $model->setTitre($_POST['titre']);
        $model->setNbrePages(!empty($_POST['nbrePages']) ? (int)$_POST['nbrePages'] : 0);
        $model->setIdCategorie((int)$_POST['idCategorie']);
        $model->update();
        header("Location: ".URL."livre/index");
    }
    public function delete($id){
        $model = new Livre();
        $model->setId((int)$id);
        $model->delete();
        header("Location: ".URL."livre/index");       
    }
}