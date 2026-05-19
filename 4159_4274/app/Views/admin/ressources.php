<?= view('layout/header') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Ressources</h2>
    <a href="/admin/ressources/nouveau" class="btn btn-success">+ Nouvelle ressource</a>
</div>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Type</th>
            <th>Capacité</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($ressources as $r): ?>
        <tr>
            <td><?= esc($r['nom']) ?></td>
            <td><?= esc($r['type']) ?></td>
            <td><?= $r['capacite'] ?></td>
            <td><?= esc($r['description']) ?></td>
            <td>
                <a href="/admin/ressources/supprimer/<?= $r['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Supprimer cette ressource ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= view('layout/footer') ?>
