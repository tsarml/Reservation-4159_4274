<?= view('layout/header') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <h2 class="mb-4">Créer un compte</h2>
        <form action="/register" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label>Nom complet</label>
                <input type="text" name="nom" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">S'inscrire</button>
        </form>
        <p class="mt-3">Déjà un compte ? <a href="/login">Se connecter</a></p>
    </div>
</div>
<?= view('layout/footer') ?>
