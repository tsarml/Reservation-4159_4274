<?= view('layout/header') ?>
<h2 class="mb-4">Créneaux disponibles</h2>
<?php if (empty($creneaux)): ?>
    <div class="alert alert-info">Aucun créneau disponible pour le moment.</div>
<?php else: ?>
<div class="row">
    <?php foreach ($creneaux as $c): ?>
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><?= esc($c['ressource_nom']) ?></h5>
                <p class="card-text">
                    <span class="badge bg-secondary"><?= esc($c['ressource_type']) ?></span><br>
                    <strong>Début :</strong> <?= date('d/m/Y H:i', strtotime($c['date_debut'])) ?><br>
                    <strong>Fin :</strong> <?= date('d/m/Y H:i', strtotime($c['date_fin'])) ?><br>
                    <strong>Places restantes :</strong> <?= $c['places_dispo'] ?>
                </p>
                <a href="/client/reserver/<?= $c['id'] ?>" class="btn btn-primary btn-sm"
                   onclick="return confirm('Confirmer la réservation ?')">
                    Réserver
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?= view('layout/footer') ?>
