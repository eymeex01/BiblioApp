<?php

namespace App\Controllers;
use App\Models\Categorie;
class CategorieController  extends Controller{
    public function index(){
        $model = new Categorie();
        $titre = "Liste des Catégories";
        $categories = $model->findAll();
        $this->render("categorie/index", compact('titre', 'categories'));        
    }

    public function add(){
        $titre = "Nouvelle Catégorie";
        $this->render("categorie/add", compact('titre'));        
    }

    public function ajouter(){
        $model = new Categorie();
        $model->setNom($_POST['nom']);
        $model->create();
        header("Location: ".URL."categorie/index");
    }

    public function edit($id){
        $model = new Categorie();
        $model->setId((int)$id);
        $categorie = $model->findById();
        $titre = "Mise à jour d'une catégorie";
        $this->render("categorie/edit", compact('titre', 'categorie'));        
    }

    public function modifier(){
        $model = new Categorie();
        $model->setId((int)$_POST['id']);
        $model->setNom($_POST['nom']);
        $model->update();
        header("Location: ".URL."categorie/index");
    }
    public function delete($id){
        $model = new Categorie();
        $model->setId((int)$id);
        $model->delete();
        header("Location: ".URL."categorie/index");       
    }
}