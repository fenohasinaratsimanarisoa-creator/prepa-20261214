<?php include __DIR__ . '/../partials/periode.php'; ?>
<p class="aide">Requête 1 : pour chaque jour, les motos qui ont roulé et leur livreur, avec 1.a les kilomètres effectués,
1.b le montant de la recette, 1.c le montant du carburant.</p>
<table>
    <thead><tr><th>Jour</th><th>Moto</th><th>Livreur</th><th class="n">Tournées</th>
        <th class="n">1.a Km effectués</th><th class="n">1.b Recette</th><th class="n">1.c Carburant</th><th class="n">Bénéfice</th></tr></thead>
    <tbody>
    <?php $prec = null; foreach ($lignes as $l): ?>
        <tr class="<?= $prec !== null && $prec !== $l['jour'] ? 'separation' : '' ?>">
            <td><a href="<?= e(url('/tournees?jour=' . $l['jour'])) ?>"><?= date_fr($l['jour']) ?></a></td>
            <td><?= e($l['moto']) ?></td>
            <td><?= e($l['livreur']) ?></td>
            <td class="n"><?= (int) $l['nb_tournees'] ?></td>
            <td class="n"><?= nb($l['km_effectues'], 1) ?></td>
            <td class="n"><?= ar($l['montant_recette']) ?></td>
            <td class="n"><?= ar($l['montant_carburant']) ?></td>
            <td class="n"><?= ar($l['benefice']) ?></td>
        </tr>
    <?php $prec = $l['jour']; endforeach; ?>
    <?php if (!$lignes): ?><tr><td colspan="8" class="vide">Aucune donnée sur cette période.</td></tr><?php endif; ?>
    </tbody>
</table>
