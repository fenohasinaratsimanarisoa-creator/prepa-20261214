<?php include __DIR__ . '/../partials/periode.php'; ?>
<p class="aide">Requête 4 : pour chaque jour, la tournée dont le bénéfice (recette − carburant) est le plus élevé.
En cas d'égalité, toutes les tournées ex aequo sont listées.</p>
<table>
    <thead><tr><th>Jour</th><th>N°</th><th>Moto</th><th>Livreur</th><th>Dépôt → zone</th><th>Horaires</th>
        <th class="n">Km</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th><th class="n">Bénéfice / km</th></tr></thead>
    <tbody>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><a href="<?= e(url('/tournees?jour=' . $l['jour'])) ?>"><?= date_fr($l['jour']) ?></a></td>
            <td><?= (int) $l['id_tournee'] ?></td>
            <td><?= e($l['immatriculation']) ?></td>
            <td><?= e($l['livreur']) ?></td>
            <td><?= e($l['depot']) ?> → <?= e($l['zone']) ?></td>
            <td><?= heure($l['date_debut']) ?> – <?= heure($l['date_fin']) ?></td>
            <td class="n"><?= nb($l['km'], 1) ?></td>
            <td class="n"><?= ar($l['recette']) ?></td>
            <td class="n"><?= ar($l['carburant']) ?></td>
            <td class="n"><strong><?= ar($l['benefice']) ?></strong></td>
            <td class="n"><?= ar($l['benefice_par_km']) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$lignes): ?><tr><td colspan="11" class="vide">Aucune donnée sur cette période.</td></tr><?php endif; ?>
    </tbody>
</table>
