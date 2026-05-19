<?= view('layout/header') ?>
<h2 class="mb-4">Liste des clients</h2>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Inscrit le</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $c): ?>
        <tr>
            <td><?= esc($c['nom']) ?></td>
            <td><?= esc($c['email']) ?></td>
            <td><?= $c['created_at'] ? date('d/m/Y', strtotime($c['created_at'])) : '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= view('layout/footer') ?>
