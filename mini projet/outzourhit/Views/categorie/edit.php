<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="mb-3">
      <a href="../index" class="btn btn-outline-dark">Retour à la liste</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Modifier la catégorie</h4>
        <span class="badge bg-secondary">ID #<?= str_pad($categorie['id'], 3, '0', STR_PAD_LEFT) ?></span>
      </div>
      <div class="card-body">
        <form method="post" action="../modifier">
          <input type="hidden" name="id" value="<?= $categorie['id'] ?>">

          <div class="mb-3">
            <label for="nom" class="form-label">Nom de la catégorie</label>
            <input type="text" name="nom" id="nom" class="form-control"
                   value="<?= htmlspecialchars($categorie['nom']) ?>" required>
            <div class="form-text">
              Valeur d'origine : <em><?= htmlspecialchars($categorie['nom']) ?></em>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-4">
            <a href="../index" class="btn btn-secondary">Annuler</a>
            <button class="btn btn-danger" type="submit">Enregistrer</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
