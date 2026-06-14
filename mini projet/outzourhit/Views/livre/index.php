<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><?= $titre ?></h2>
  <a href="add" class="btn btn-danger">Nouveau livre</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="mb-3">
      <input type="text" id="searchBooks" class="form-control" placeholder="Rechercher un livre...">
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th style="width: 80px">ID</th>
            <th>Titre</th>
            <th>Pages</th>
            <th>Catégorie</th>
            <th class="text-end" style="width: 200px">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($livres as $livre): ?>
          <tr>
            <td><span class="badge bg-secondary"><?= str_pad($livre['id'], 3, '0', STR_PAD_LEFT) ?></span></td>
            <td class="fw-bold"><?= htmlspecialchars($livre['titre']) ?></td>
            <td><?= $livre['nbrePages'] ?> pages</td>
            <td><span class="badge bg-dark"><?= htmlspecialchars($livre['nom']) ?></span></td>
            <td class="text-end">
              <a href="edit/<?= $livre['id'] ?>" class="btn btn-sm btn-warning me-1">Modifier</a>
              <a href="delete/<?= $livre['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Supprimer ce livre ?')">Supprimer</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
document.getElementById('searchBooks').addEventListener('keyup', function () {
  const v = this.value.toLowerCase();
  document.querySelectorAll('tbody tr').forEach(row => {
    row.style.display = row.innerText.toLowerCase().includes(v) ? '' : 'none';
  });
});
</script>