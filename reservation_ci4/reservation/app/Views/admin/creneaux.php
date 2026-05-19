<?= view('layout/header') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Créneaux</h2>
    <a href="/admin/creneaux/nouveau" class="btn btn-success">+ Nouveau créneau</a>
</div>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Ressource</th>
            <th>Type</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Places</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($creneaux as $c): ?>
        <tr>
            <td><?= esc($c['ressource_nom']) ?></td>
            <td><?= esc($c['ressource_type']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($c['date_debut'])) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($c['date_fin'])) ?></td>
            <td><?= $c['places_dispo'] ?></td>
            <td>
                <a href="/admin/creneaux/supprimer/<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Supprimer ce créneau ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= view('layout/footer') ?>
