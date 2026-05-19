<?= view('layout/header') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Mon profil</h2>
        <form action="/client/profil/update" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" value="<?= esc(session()->get('nom')) ?>" required>
            </div>
            <div class="mb-3">
                <label>Nouveau mot de passe <small class="text-muted">(laisser vide si inchangé)</small></label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
        </form>
    </div>
</div>
<?= view('layout/footer') ?>
