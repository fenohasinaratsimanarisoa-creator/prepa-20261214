<?php include __DIR__ . '/../partials/periode.php'; ?>
<p class="aide">Requête 2 : bénéfice = recette − carburant, cumulé par moto sur la période.</p>
<?php $max = 0; foreach ($lignes as $l) { $max = max($max, (float) $l['total_benefice']); } ?>
<table>
    <thead><tr><th>Moto</th><th>Modèle</th><th class="n">Tournées</th><th class="n">Km</th><th class="n">Recette</th>
        <th class="n">Carburant</th><th class="n">Bénéfice</th><th class="barre-col"></th></tr></thead>
    <tbody>
    <?php $t = ['n' => 0, 'km' => 0, 'r' => 0, 'c' => 0, 'b' => 0]; foreach ($lignes as $l):
        $t['n'] += $l['nb_tournees']; $t['km'] += $l['km']; $t['r'] += $l['total_recette']; $t['c'] += $l['total_carburant']; $t['b'] += $l['total_benefice']; ?>
        <tr>
            <td><?= e($l['immatriculation']) ?></td>
            <td><?= e($l['marque'] . ' ' . $l['modele']) ?></td>
            <td class="n"><?= (int) $l['nb_tournees'] ?></td>
            <td class="n"><?= nb($l['km'], 1) ?></td>
            <td class="n"><?= ar($l['total_recette']) ?></td>
            <td class="n"><?= ar($l['total_carburant']) ?></td>
            <td class="n"><strong><?= ar($l['total_benefice']) ?></strong></td>
            <td class="barre-col"><span class="barre" style="width: <?= $max > 0 ? round(max(0, $l['total_benefice']) / $max * 100) : 0 ?>%"></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="2">Total</th><th class="n"><?= (int) $t['n'] ?></th><th class="n"><?= nb($t['km'], 1) ?></th>
        <th class="n"><?= ar($t['r']) ?></th><th class="n"><?= ar($t['c']) ?></th><th class="n"><?= ar($t['b']) ?></th><th></th></tr></tfoot>
</table>
