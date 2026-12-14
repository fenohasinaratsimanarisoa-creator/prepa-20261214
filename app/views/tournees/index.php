<form class="filtre" method="get">
    <a class="bouton secondaire" href="?jour=<?= e($precedent) ?>">← Jour précédent</a>
    <label>Jour <input type="date" name="jour" value="<?= e($jour) ?>"></label>
    <button type="submit">Afficher</button>
    <a class="bouton secondaire" href="?jour=<?= e($suivant) ?>">Jour suivant →</a>
    <a class="bouton" href="<?= e(url('/tournees/nouvelle')) ?>">+ Saisir une tournée</a>
</form>

<h2>Affectations moto / livreur</h2>
<?php if ($affectations): ?>
    <ul class="etiquettes">
        <?php foreach ($affectations as $a): ?>
            <li><strong><?= e($a['immatriculation']) ?></strong> ↔ <?= e($a['livreur']) ?></li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p class="vide">Aucune moto n'a roulé ce jour-là.</p>
<?php endif; ?>

<h2>Tournées</h2>
<table>
    <thead><tr><th>N°</th><th>Moto</th><th>Livreur</th><th>Dépôt → zone</th><th>Début</th><th>Fin</th>
        <th class="n">Km</th><th class="n">Recette</th><th class="n">Carburant</th><th class="n">Bénéfice</th><th></th></tr></thead>
    <tbody>
    <?php $tot = ['km' => 0, 'r' => 0, 'c' => 0, 'b' => 0]; ?>
    <?php foreach ($tournees as $t): ?>
        <?php $tot['km'] += $t['km']; $tot['r'] += $t['recette']; $tot['c'] += $t['carburant']; $tot['b'] += $t['benefice']; ?>
        <tr>
            <td><?= (int) $t['id_tournee'] ?></td>
            <td><?= e($t['immatriculation']) ?></td>
            <td><?= e($t['livreur']) ?></td>
            <td><?= e($t['depot']) ?> → <?= e($t['zone']) ?></td>
            <td><?= heure($t['date_debut']) ?></td>
            <td><?= heure($t['date_fin']) ?></td>
            <td class="n"><?= nb($t['km'], 1) ?></td>
            <td class="n"><?= ar($t['recette']) ?></td>
            <td class="n"><?= ar($t['carburant']) ?></td>
            <td class="n"><?= ar($t['benefice']) ?></td>
            <td>
                <form method="post" action="<?= e(url('/tournees/' . (int) $t['id_tournee'] . '/supprimer')) ?>"
                      onsubmit="return confirm('Supprimer la tournée n°<?= (int) $t['id_tournee'] ?> ?');">
                    <input type="hidden" name="jour" value="<?= e($jour) ?>">
                    <button class="lien-danger" type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$tournees): ?><tr><td colspan="11" class="vide">Aucune tournée ce jour-là.</td></tr><?php endif; ?>
    </tbody>
    <?php if ($tournees): ?>
    <tfoot><tr><th colspan="6">Total</th><th class="n"><?= nb($tot['km'], 1) ?></th><th class="n"><?= ar($tot['r']) ?></th>
        <th class="n"><?= ar($tot['c']) ?></th><th class="n"><?= ar($tot['b']) ?></th><th></th></tr></tfoot>
    <?php endif; ?>
</table>
