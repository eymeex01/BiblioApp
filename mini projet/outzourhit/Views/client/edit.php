<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="mb-3 d-flex justify-content-between align-items-center">
      <h2><?= $titre ?></h2>
      <a href="../index" class="btn btn-outline-dark">Retour</a>
    </div>

    <div class="alert alert-info text-center py-2 mb-3">
      Vous modifiez le client <strong>#<?= $client['id'] ?></strong>
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-4">
        <form method="post" action="../modifier">
          <input type="hidden" name="id" value="<?= $client['id'] ?>">

          <div class="mb-3">
            <label for="nom" class="form-label">Nom complet</label>
            <input type="text" name="nom" id="nom" class="form-control"
                   value="<?= htmlspecialchars($client['nom']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" name="telephone" id="telephone" class="form-control"
                   value="<?= htmlspecialchars($client['telephone']) ?>">
          </div>

          <hr class="my-4">

          <div class="mb-4">
            <label for="adresse" class="form-label">Adresse</label>
            <textarea name="adresse" id="adresse" class="form-control" rows="3"><?= htmlspecialchars($client['adresse']) ?></textarea>
          </div>

          <div class="d-grid">
            <button class="btn btn-danger btn-lg" type="submit">Enregistrer les modifications</button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>