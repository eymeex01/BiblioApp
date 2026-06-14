<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="mb-3 d-flex justify-content-between align-items-center">
      <h2><?= $titre ?></h2>
      <a href="index" class="btn btn-outline-dark">Retour</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h4 class="mb-0">Nouveau livre</h4>
      </div>
      <div class="card-body p-4">
        <form method="post" action="ajouter">

          <div class="mb-3">
            <label for="titre" class="form-label">Titre du livre</label>
            <input type="text" name="titre" id="titre" class="form-control"
                   placeholder="Ex: Le Petit Prince" required>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nbrePages" class="form-label">Nombre de pages</label>
              <input type="number" name="nbrePages" id="nbrePages" class="form-control"
                     placeholder="Ex: 250">
            </div>
            <div class="col-md-6 mb-3">
              <label for="idCategorie" class="form-label">Catégorie</label>
              <select name="idCategorie" id="idCategorie" class="form-select">
                <?php foreach($categories as $categorie): ?>
                  <option value="<?= $categorie['id'] ?>"><?= htmlspecialchars($categorie['nom']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="d-grid mt-4">
            <button class="btn btn-danger btn-lg" type="submit">Ajouter le livre</button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>