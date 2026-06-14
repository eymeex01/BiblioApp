<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><?= $titre ?></h2>
  <a href="add" class="btn btn-danger">Nouveau client</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="mb-3">
      <form method="GET" action="" class="row g-2">
        <input type="hidden" name="p" value="client/index">
        <div class="col-auto">
          <input type="text" name="search" class="form-control" placeholder="Rechercher un client..."
                 value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-dark">Rechercher</button>
        </div>
      </form>
    </div>

    <?php if(empty($clients)): ?>
      <div class="alert alert-info text-center my-4">
        Aucun client trouvé.
      </div>
    <?php else: ?>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th style="width: 80px">ID</th>
            <th>Nom</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            <th class="text-end" style="width: 250px">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($clients as $client): ?>
          <tr>
            <td><span class="badge bg-secondary"><?= str_pad($client['id'], 3, '0', STR_PAD_LEFT) ?></span></td>
            <td class="fw-bold"><?= htmlspecialchars($client['nom']) ?></td>
            <td><?= htmlspecialchars($client['telephone']) ?></td>
            <td><?= htmlspecialchars($client['adresse']) ?: '—' ?></td>
            <td class="text-end">
              <a href="<?= URL ?>emprunt/client/<?= $client['id'] ?>" class="btn btn-sm btn-info text-white me-1">Emprunts</a>
              <a href="edit/<?= $client['id'] ?>" class="btn btn-sm btn-warning me-1">Modifier</a>
              <a href="delete/<?= $client['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Supprimer ce client ?')">Supprimer</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>