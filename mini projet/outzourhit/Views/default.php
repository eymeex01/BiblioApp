<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblio App</title>
    <!-- Bootstrap 5 CSS standard -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      /* Thème personnalisé Rouge & Noir (Rendu simple) */
      body {
        background-color: #f8f9fa;
        color: #333;
      }
      .navbar-custom {
        background-color: #1a1a1a !important;
      }
      .navbar-brand-custom {
        color: #e02020 !important;
        font-weight: 700;
        font-size: 1.4rem;
      }
      /* Uniquement l'onglet actif est mis en surbrillance rouge */
      .navbar-nav .nav-link.active {
        background-color: #e02020 !important;
        color: #ffffff !important;
        border-radius: 4px;
        font-weight: 600;
      }
      .navbar-nav .nav-link {
        color: #cccccc;
        transition: color 0.15s ease-in-out;
        padding: 8px 16px;
      }
      .navbar-nav .nav-link:hover {
        color: #ffffff;
      }
      .footer-custom {
        background-color: #1a1a1a;
        color: #888888;
        padding: 15px 0;
        margin-top: 50px;
        font-size: 0.9rem;
      }
    </style>
  </head>
  <body>

    <?php
    $current_p = $_GET['p'] ?? '';
    $activePage = 'home';
    if (strpos($current_p, 'livre') === 0) {
        $activePage = 'livre';
    } elseif (strpos($current_p, 'categorie') === 0) {
        $activePage = 'categorie';
    } elseif (strpos($current_p, 'client') === 0) {
        $activePage = 'client';
    } elseif (strpos($current_p, 'emprunt') === 0) {
        $activePage = 'emprunt';
    } elseif (strpos($current_p, 'home') === 0) {
        $activePage = 'home';
    } else {
        $activePage = empty($current_p) ? 'home' : '';
    }
    ?>

    <!-- Navbar standard -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
      <div class="container">
        <a class="navbar-brand navbar-brand-custom" href="<?= URL ?>home/index">Biblio App</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link <?= ($activePage === 'home' ? 'active' : '') ?>" href="<?= URL ?>home/index">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($activePage === 'livre' ? 'active' : '') ?>" href="<?= URL ?>livre/index">Livres</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($activePage === 'categorie' ? 'active' : '') ?>" href="<?= URL ?>categorie/index">Catégories</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($activePage === 'client' ? 'active' : '') ?>" href="<?= URL ?>client/index">Clients</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= ($activePage === 'emprunt' ? 'active' : '') ?>" href="<?= URL ?>emprunt/index">Emprunts</a>
            </li>
          </ul>
          <span class="navbar-text text-white-50">
            Prof. Outzourhit | 1CI ISI
          </span>
        </div>
      </div>
    </nav>

    <!-- Contenu principal -->
    <div class="container my-5">
      
      <!-- Messages Flash Bootstrap -->
      <?php if(!empty($_SESSION['erreur'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= $_SESSION['erreur']; unset($_SESSION['erreur']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <?php if(!empty($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= $_SESSION['message']; unset($_SESSION['message']); ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endif; ?>

      <!-- Insertion de la vue active -->
      <?= $contenu ?>
      
    </div>

    <!-- Footer standard -->
    <footer class="footer-custom text-center border-top">
      <div class="container">
        &copy; <?= date('Y') ?> Biblio App &mdash; Gestion de bibliothèque universitaire
      </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS standard (comprend Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>