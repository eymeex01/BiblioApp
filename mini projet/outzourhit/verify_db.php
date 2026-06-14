<?php

header('Content-Type: text/plain; charset=utf-8');

echo "=== DÉBUT DES VÉRIFICATIONS DE LA BASE DE DONNÉES (bibliodbV2) ===\n\n";


echo "[1/4] Connexion à la base de données... ";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=bibliodbV2;charset=utf8", "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    echo "RÉUSSIE !\n";
} catch (Exception $e) {
    echo "ÉCHEC !\nErreur : " . $e->getMessage() . "\n";
    exit(1);
}


echo "[2/4] Vérification de l'existence des tables... \n";
$requiredTables = ['categories', 'livres', 'clients', 'emprunts'];
$missingTables = [];

foreach ($requiredTables as $table) {
    try {
        $stmt = $pdo->query("SELECT 1 FROM `$table` LIMIT 1");
        echo "  - Table '$table' : PRÉSENTE\n";
    } catch (PDOException $e) {
        echo "  - Table '$table' : MANQUANTE ou ERREUR (" . $e->getMessage() . ")\n";
        $missingTables[] = $table;
    }
}

if (count($missingTables) > 0) {
    echo "Vérification échouée. Veuillez importer 'database.sql' dans votre serveur MySQL.\n";
    exit(1);
}


echo "[3/4] Vérification des colonnes critiques... \n";
$checks = [
    'categories' => ['id', 'nom'],
    'livres' => ['id', 'titre', 'nbrePages', 'idCategorie'],
    'clients' => ['id', 'nom', 'telephone', 'adresse'],
    'emprunts' => ['id', 'client_id', 'livre_id', 'dateEmprunt', 'dateRetourPrevue', 'dateRetourEffective', 'statut']
];

$allColumnsMatch = true;
foreach ($checks as $table => $columns) {
    try {
        $stmt = $pdo->query("DESCRIBE `$table`");
        $actualCols = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        foreach ($columns as $col) {
            if (!in_array($col, $actualCols)) {
                echo "  - ERREUR : Colonne '$col' manquante dans la table '$table'\n";
                $allColumnsMatch = false;
            }
        }
    } catch (PDOException $e) {
        $allColumnsMatch = false;
    }
}

if ($allColumnsMatch) {
    echo "  - Toutes les colonnes obligatoires sont validées avec succès.\n";
} else {
    echo "Échec de validation de la structure de données.\n";
    exit(1);
}


echo "[4/4] Vérification des données initiales... \n";
try {
    $numCats = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $numBooks = $pdo->query("SELECT COUNT(*) FROM livres")->fetchColumn();
    $numClients = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
    $numLoans = $pdo->query("SELECT COUNT(*) FROM emprunts")->fetchColumn();

    echo "  - Nombre de catégories : $numCats\n";
    echo "  - Nombre de livres : $numBooks\n";
    echo "  - Nombre de clients : $numClients\n";
    echo "  - Nombre d'emprunts : $numLoans\n";
    
    echo "\n=== TOUTES LES VÉRIFICATIONS SONT RÉUSSIES ! ===\n";
    echo "L'application MVC est prête à fonctionner dans XAMPP.\n";
} catch (PDOException $e) {
    echo "  - ERREUR lors de la comptabilisation des enregistrements : " . $e->getMessage() . "\n";
    exit(1);
}
?>
