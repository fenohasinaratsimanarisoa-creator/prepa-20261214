<?php include __DIR__ . '/../partials/periode.php'; ?>
<?php if ($parametres): ?>
<p class="aide">Règle en vigueur aujourd'hui : <strong><?= nb($parametres['pourcentage_haut']) ?> %</strong> du versement si
    versement ≥ minimum, sinon <strong><?= nb($parametres['pourcentage_bas']) ?> %</strong>.
    Chaque journée est calculée avec le minimum et les pourcentages en vigueur ce jour-là.
    <a href="<?= e(url('/salaires/parametres')) ?>">Modifier les pourcentages</a></p>
<?php endif; ?>

<table>
    <thead><tr><th>Jour</th><th>Livreur</th><th>Moto</th><th class="n">Tournées</th><th class="n">Versement</th>
        <th class="n">Minimum</th><th>Atteint ?</th><th class="n">%</th><th class="n">Salaire</th></tr></thead>
    <tbody>
    <?php foreach ($salaires as $s): ?>
        <tr>
            <td><?= date_fr($s['jour']) ?></td>
            <td><?= e($s['livreur']) ?></td>
            <td><?= e($s['moto']) ?></td>
            <td class="n"><?= (int) $s['nb_tournees'] ?></td>
            <td class="n"><?= ar($s['versement']) ?></td>
            <td class="n"><?= $s['minimum'] === null ? 'non défini' : ar($s['minimum']) ?></td>
            <td><?php if ($s['minimum'] !== null): ?>
                    <?= $s['versement'] >= $s['minimum'] ? '<span class="badge ok">oui</span>' : '<span class="badge non">non</span>' ?>
                <?php endif; ?></td>
            <td class="n"><?= $s['pourcentage'] === null ? '—' : nb($s['pourcentage']) . ' %' ?></td>
            <td class="n"><strong><?= ar($s['salaire']) ?></strong></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$salaires): ?><tr><td colspan="9" class="vide">Aucune journée travaillée sur cette période.</td></tr><?php endif; ?>
    </tbody>
</table>

<?php if (count($totaux) && $du !== $au): ?>
<h2>Total par livreur sur la période</h2>
<table>
    <thead><tr><th>Livreur</th><th class="n">Jours travaillés</th><th class="n">Total versé</th><th class="n">Total salaire</th></tr></thead>
    <tbody>
    <?php foreach ($totaux as $t): ?>
        <tr><td><?= e($t['livreur']) ?></td><td class="n"><?= (int) $t['jours'] ?></td>
            <td class="n"><?= ar($t['versement']) ?></td><td class="n"><strong><?= ar($t['salaire']) ?></strong></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
