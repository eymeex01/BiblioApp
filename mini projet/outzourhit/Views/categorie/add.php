<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="mb-3">
      <a href="index" class="btn btn-outline-dark">Retour à la liste</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h4 class="mb-0">Nouvelle catégorie</h4>
      </div>
      <div class="card-body">
        <form method="post" action="ajouter">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom de la catégorie</label>
            <input type="text" name="nom" id="nom" class="form-control"
                   placeholder="Ex: Roman, Policier, Science-fiction…"
                   autocomplete="off" required>
            
            <div class="mt-3">
              <span class="text-muted small">Suggestions :</span>
              <div class="d-flex flex-wrap gap-2 mt-1">
                <?php foreach(['Roman','Policier','Science-fiction','Biographie','Essai'] as $s): ?>
                  <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.getElementById('nom').value='<?= $s ?>'"><?= $s ?></button>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-4">
            <a href="index" class="btn btn-secondary">Annuler</a>
            <button class="btn btn-danger" type="submit">Ajouter</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>