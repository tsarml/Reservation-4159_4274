<?= view('layout/header') ?>
<h2 class="mb-4">Toutes les réservations</h2>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Client</th>
            <th>Email</th>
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
            <td><?= esc($r['client_nom']) ?></td>
            <td><?= esc($r['email']) ?></td>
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
                <form action="/admin/reservation/statut/<?= $r['id'] ?>" method="post" class="d-flex gap-1">
                    <?= csrf_field() ?>
                    <select name="statut" class="form-select form-select-sm" style="width:130px">
                        <option value="en_attente" <?= $r['statut']==='en_attente'?'selected':'' ?>>En attente</option>
                        <option value="confirmee"  <?= $r['statut']==='confirmee'?'selected':'' ?>>Confirmée</option>
                        <option value="refusee"    <?= $r['statut']==='refusee'?'selected':'' ?>>Refusée</option>
                        <option value="annulee"    <?= $r['statut']==='annulee'?'selected':'' ?>>Annulée</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">OK</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= view('layout/footer') ?>
