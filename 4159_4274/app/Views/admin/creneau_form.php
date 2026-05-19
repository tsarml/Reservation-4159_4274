<?= view('layout/header') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Nouveau créneau</h2>
        <form action="/admin/creneaux/creer" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label>Ressource</label>
                <select name="ressource_id" class="form-select" required>
                    <?php foreach ($ressources as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= esc($r['nom']) ?> (<?= esc($r['type']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Date et heure de début</label>
                <input type="datetime-local" name="date_debut" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Date et heure de fin</label>
                <input type="datetime-local" name="date_fin" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Places disponibles</label>
                <input type="number" name="places_dispo" class="form-control" min="1" required>
            </div>
            <button type="submit" class="btn btn-success">Créer</button>
            <a href="/admin/creneaux" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>
<?= view('layout/footer') ?>
