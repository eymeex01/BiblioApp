<?php

namespace App\Controllers;

use PDO;

class Controller {

    private string $template = "default";
    private PDO $pdo;

    public function __construct(){
        $this->pdo = new PDO(
            "mysql:host=localhost;dbname=bibliodbV2;charset=utf8",
            "root",
            "",
            [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }

    protected function query(string $sql, array $params = []): array {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function render(string $fichier, array $data = []){
        extract($data);
        ob_start();
        require_once "./Views/$fichier.php";
        $contenu = ob_get_clean();
        require_once "./Views/$this->template.php";
    }
}