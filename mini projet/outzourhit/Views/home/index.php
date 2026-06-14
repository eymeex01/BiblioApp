
<!-- Cartes d'indicateurs de statistiques -->
<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="card bg-white border border-danger shadow-sm h-100 text-center py-3">
      <div class="card-body">
        <h2 class="display-6 fw-bold text-danger"><?= $nbLivres ?? 0 ?></h2>
        <p class="text-muted mb-0 fw-semibold">Livres au catalogue</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-white border border-danger shadow-sm h-100 text-center py-3">
      <div class="card-body">
        <h2 class="display-6 fw-bold text-danger"><?= $nbClients ?? 0 ?></h2>
        <p class="text-muted mb-0 fw-semibold">Clients inscrits</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-white border border-danger shadow-sm h-100 text-center py-3">
      <div class="card-body">
        <h2 class="display-6 fw-bold text-danger"><?= $nbEmprunts ?? 0 ?></h2>
        <p class="text-muted mb-0 fw-semibold">Emprunts en cours</p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-white border border-danger shadow-sm h-100 text-center py-3">
      <div class="card-body">
        <h2 class="display-6 fw-bold text-danger"><?= $nbCategories ?? 0 ?></h2>
        <p class="text-muted mb-0 fw-semibold">Catégories</p>
      </div>
    </div>
  </div>
</div>

<!-- Section d'activités et derniers ajouts -->
<div class="row g-4 mb-4">
  <div class="col-md-7">
    <div class="card shadow-sm h-100">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">Derniers livres ajoutés</span>
        <a href="<?= URL ?>livre/index" class="link-light small text-decoration-none">Voir tout</a>
      </div>
      <div class="card-body p-0">
        <?php if(!empty($derniersLivres)): ?>
          <ul class="list-group list-group-flush">
            <?php foreach($derniersLivres as $livre): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div>
                  <h6 class="mb-1 fw-bold text-dark"><?= htmlspecialchars($livre['titre']) ?></h6>
                  <small class="text-muted">Catégorie : <?= htmlspecialchars($livre['nom'] ?? '') ?></small>
                </div>
                <span class="badge bg-secondary"><?= $livre['nbrePages'] ?> pages</span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="text-muted text-center py-4 mb-0">Aucun livre pour le moment.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card shadow-sm h-100">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">Activité récente</span>
        <a href="<?= URL ?>emprunt/index" class="link-light small text-decoration-none">Voir tout</a>
      </div>
      <div class="card-body p-0">
        <?php if(!empty($activites)): ?>
          <ul class="list-group list-group-flush">
            <?php foreach($activites as $act): ?>
              <li class="list-group-item py-3">
                <div class="d-flex justify-content-between">
                  <span class="small text-dark fw-bold"><?= htmlspecialchars($act['texte']) ?></span>
                </div>
                <small class="text-muted d-block mt-1"><?= $act['date'] ?></small>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="text-muted text-center py-4 mb-0">Aucune activité récente.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
