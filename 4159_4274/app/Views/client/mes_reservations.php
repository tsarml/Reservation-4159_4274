<?= view('layout/header') ?>
<h2 class="mb-4">Mes réservations</h2>
<?php if (empty($reservations)): ?>
    <div class="alert alert-info">Vous n'avez aucune réservation.</div>
<?php else: ?>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Ressource</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservations as $r): ?>
        <tr>
            <td><?= esc($r['ressource_nom']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['date_debut'])) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['date_fin'])) ?></td>
            <td>
                <?php
                $badge = ['en_attente' => 'warning', 'confirmee' => 'success', 'annulee' => 'danger', 'refusee' => 'secondary'];
                $b = $badge[$r['statut']] ?? 'light';
                ?>
                <span class="badge bg-<?= $b ?>"><?= $r['statut'] ?></span>
            </td>
            <td>
                <?php if ($r['statut'] === 'en_attente'): ?>
                <a href="/client/annuler/<?= $r['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Annuler cette réservation ?')">Annuler</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?= view('layout/footer') ?>
