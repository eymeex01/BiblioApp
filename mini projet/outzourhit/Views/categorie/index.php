<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><?= $titre ?></h2>
  <a href="add" class="btn btn-danger">Nouvelle catégorie</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="mb-3">
      <input type="text" id="searchCategory" class="form-control" placeholder="Rechercher une catégorie...">
    </div>
    
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th style="width: 100px">ID</th>
            <th>Nom</th>
            <th class="text-end" style="width: 200px">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($categories as $categorie): ?>
          <tr>
            <td><span class="badge bg-secondary"><?= str_pad($categorie['id'], 3, '0', STR_PAD_LEFT) ?></span></td>
            <td><?= htmlspecialchars($categorie['nom']) ?></td>
            <td class="text-end">
              <a href="edit/<?= $categorie['id'] ?>" class="btn btn-sm btn-warning me-1">Modifier</a>
              <a href="delete/<?= $categorie['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
document.getElementById('searchCategory').addEventListener('keyup', function() {
  const v = this.value.toLowerCase();
  document.querySelectorAll('tbody tr').forEach(row => {
    const nom = row.cells[1].textContent.toLowerCase();
    row.style.display = nom.includes(v) ? '' : 'none';
  });
});
</script>