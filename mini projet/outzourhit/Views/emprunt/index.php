<?php
$uri = $_GET['p'] ?? '';
$activeTab = 'tous';
if(str_contains($uri, 'encours'))    $activeTab = 'encours';
elseif(str_contains($uri, 'historique')) $activeTab = 'historique';
elseif(str_contains($uri, 'client')) $activeTab = 'client';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><?= $titre ?></h2>
  <a href="<?= URL ?>emprunt/add" class="btn btn-danger">Nouvel emprunt</a>
</div>

<!-- Onglets de filtres -->
<?php if($activeTab !== 'client'): ?>
<ul class="nav nav-tabs mb-4">
  <li class="nav-item">
    <a class="nav-link <?= $activeTab=='tous' ? 'active text-danger fw-bold' : 'text-dark' ?>" href="?p=emprunt/index">Tous</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?= $activeTab=='encours' ? 'active text-danger fw-bold' : 'text-dark' ?>" href="?p=emprunt/encours">En cours</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?= $activeTab=='historique' ? 'active text-danger fw-bold' : 'text-dark' ?>" href="?p=emprunt/historique">Historique</a>
  </li>
</ul>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="mb-3">
      <form method="GET" action="" class="row g-2">
        <input type="hidden" name="p" value="<?= htmlspecialchars($uri ?: 'emprunt/index') ?>">
        <div class="col-auto">
          <input type="text" name="search" class="form-control" placeholder="Rechercher un emprunt..."
                 value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-dark">Rechercher</button>
        </div>
      </form>
    </div>

    <?php if(empty($emprunts)): ?>
      <div class="alert alert-info text-center my-4">
        Aucun emprunt trouvé.
      </div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Client</th>
            <th>Livre</th>
            <th>Date emprunt</th>
            <th>Retour prévu</th>
            <th>Retour effectif</th>
            <th>Statut</th>
            <th class="text-end" style="width: 150px">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($emprunts as $emprunt): ?>
            <tr>
              <td class="fw-bold"><?= htmlspecialchars($emprunt['nom']) ?></td>
              <td><?= htmlspecialchars($emprunt['titre']) ?></td>
              <td><?= $emprunt['dateEmprunt'] ?></td>
              <td class="<?= ($emprunt['statut']=='EN_COURS' && $emprunt['dateRetourPrevue'] < date('Y-m-d')) ? 'text-danger fw-bold' : '' ?>">
                <?= $emprunt['dateRetourPrevue'] ?>
                <?php if($emprunt['statut']=='EN_COURS' && $emprunt['dateRetourPrevue'] < date('Y-m-d')): ?>
                  <span class="badge bg-danger ms-1">Retard</span>
                <?php endif; ?>
              </td>
              <td><?= $emprunt['dateRetourEffective'] ? $emprunt['dateRetourEffective'] : '—' ?></td>
              <td>
                <?php if($emprunt['statut']=='EN_COURS'): ?>
                  <span class="badge bg-warning text-dark">En cours</span>
                <?php else: ?>
                  <span class="badge bg-success">Rendu</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <?php if($emprunt['statut']=='EN_COURS'): ?>
                  <a href="<?= URL ?>emprunt/retour/<?= $emprunt['id'] ?>" class="btn btn-sm btn-success text-white"
                     onclick="return confirm('Confirmer le retour de ce livre ?')">Rendre le livre</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>