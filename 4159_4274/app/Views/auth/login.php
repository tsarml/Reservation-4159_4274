<?= view('layout/header') ?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <h2 class="mb-4">Connexion</h2>
        <form action="/login" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
        </form>
        <p class="mt-3">Pas encore de compte ? <a href="/register">S'inscrire</a></p>
    </div>
</div>
<?= view('layout/footer') ?>
