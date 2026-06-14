<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="mb-3 d-flex justify-content-between align-items-center">
      <h2><?= $titre ?></h2>
      <a href="index" class="btn btn-outline-dark">Retour</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h4 class="mb-0">Nouvel emprunt</h4>
      </div>
      <div class="card-body p-4">

        <?php if(empty($livres)): ?>
          <div class="alert alert-warning text-center py-4 my-2">
            <strong>Aucun livre disponible</strong><br>
            Tous les livres sont actuellement empruntés.
          </div>
        <?php else: ?>

          <form method="post" action="ajouter">

            <div class="mb-3">
              <label for="client_id" class="form-label">Client</label>
              <select name="client_id" id="client_id" class="form-select" required>
                <option value="" disabled selected>-- Choisir un client --</option>
                <?php foreach($clients as $client): ?>
                  <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['nom']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label for="livre_id" class="form-label">Livre à emprunter <span class="text-muted small">(disponibles uniquement)</span></label>
              <select name="livre_id" id="livre_id" class="form-select" required>
                <option value="" disabled selected>-- Choisir un livre --</option>
                <?php foreach($livres as $livre): ?>
                  <option value="<?= $livre['id'] ?>"><?= htmlspecialchars($livre['titre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <hr class="my-4">

            <div class="alert alert-secondary py-2 small mb-3">
              La date de retour est calculée automatiquement à J+14, mais reste modifiable.
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="dateEmprunt" class="form-label">Date d'emprunt</label>
                <input type="date" name="dateEmprunt" id="dateEmprunt" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label for="dateRetourPrevue" class="form-label">Retour prévu</label>
                <input type="date" name="dateRetourPrevue" id="dateRetourPrevue" class="form-control">
              </div>
            </div>

            <div class="d-grid mt-4">
              <button class="btn btn-danger btn-lg" type="submit">Enregistrer l'emprunt</button>
            </div>

          </form>

        <?php endif; ?>

      </div>
    </div>
  </div>
</div>

<script>
const dateEmpruntInput = document.getElementById('dateEmprunt');
const dateRetourInput  = document.getElementById('dateRetourPrevue');

function todayISO() {
  const d = new Date();
  d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
  return d.toISOString().split('T')[0];
}

function addDays(dateStr, days) {
  const d = new Date(dateStr);
  d.setDate(d.getDate() + days);
  d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
  return d.toISOString().split('T')[0];
}

if (dateEmpruntInput) {
  dateEmpruntInput.value = todayISO();
  if (dateRetourInput) dateRetourInput.value = addDays(todayISO(), 14);

  dateEmpruntInput.addEventListener('change', function() {
    if (this.value && dateRetourInput) {
      dateRetourInput.value = addDays(this.value, 14);
    }
  });
}
</script>