<?php

namespace App\Controllers;

class HomeController extends Controller {
    public function index(){
        $titre = "Page d'accueil";

        $nbLivres     = $this->query("SELECT COUNT(*) as nb FROM livres")[0]['nb'];
        $nbClients    = $this->query("SELECT COUNT(*) as nb FROM clients")[0]['nb'];
        $nbCategories = $this->query("SELECT COUNT(*) as nb FROM categories")[0]['nb'];
        $nbEmprunts   = $this->query("SELECT COUNT(*) as nb FROM emprunts WHERE statut = 'EN_COURS'")[0]['nb'];

        $derniersLivres = $this->query("
    SELECT l.titre, l.nbrePages, c.nom AS nom
    FROM livres l
    LEFT JOIN categories c ON l.idCategorie = c.id
    ORDER BY l.id DESC
    LIMIT 5
");

        $activites = $this->query("
            SELECT
                CONCAT(cl.nom, ' a emprunté \"', l.titre, '\"') AS texte,
                e.dateEmprunt AS date
            FROM emprunts e
            JOIN clients cl ON e.client_id = cl.id
            JOIN livres l ON e.livre_id = l.id
            ORDER BY e.id DESC
            LIMIT 5
        ");

        $this->render("home/index", compact(
            'titre',
            'nbLivres',
            'nbClients',
            'nbCategories',
            'nbEmprunts',
            'derniersLivres',
            'activites'
        ));
    }
}