<?= view('layout/header') ?>
<h2 class="mb-4">Tableau de bord</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body text-center">
                <h3><?= $total_reservations ?></h3>
                <p class="card-text">Total réservations</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body text-center">
                <h3><?= $reservations_attente ?></h3>
                <p class="card-text">En attente</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body text-center">
                <h3><?= $total_creneaux ?></h3>
                <p class="card-text">Créneaux</p>
            </div>
        </div>
    </div>
</div>
<?= view('layout/footer') ?>
