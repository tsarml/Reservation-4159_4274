<?= view('layout/header') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Nouvelle ressource</h2>
        <form action="/admin/ressources/creer" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-select" required>
                    <option value="salle">Salle</option>
                    <option value="terrain">Terrain</option>
                    <option value="cours">Cours</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Capacité</label>
                <input type="number" name="capacite" class="form-control" min="1" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Créer</button>
            <a href="/admin/ressources" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</div>
<?= view('layout/footer') ?>
