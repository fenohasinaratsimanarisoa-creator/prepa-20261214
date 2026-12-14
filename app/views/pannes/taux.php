<form class="filtre" method="get">
    <label>Du mois <input type="month" name="du" value="<?= e($du) ?>"></label>
    <label>Au mois <input type="month" name="au" value="<?= e($au) ?>"></label>
    <button type="submit">Afficher</button>
</form>
<p class="aide">Taux = jours de panne dans le mois / <?= (int) $base ?> jours de travail × 100 (plafonné à 100 %).
Une panne à cheval sur deux mois est découpée : chaque mois ne compte que ses propres jours.
Une panne en cours est comptée jusqu'à aujourd'hui.</p>

<table>
    <thead><tr><th>Moto</th>
        <?php foreach ($mois as $m): ?><th class="n"><?= e(mois_fr($m)) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
    <?php foreach ($croise as $moto => $parMois): ?>
        <tr><td><?= e($moto) ?></td>
            <?php foreach ($mois as $m): $c = $parMois[$m]; ?>
                <td class="n <?= $c['jours_panne'] > 0 ? 'panne' : 'muet' ?>">
                    <strong><?= nb($c['taux']) ?> %</strong><br><small><?= (int) $c['jours_panne'] ?> j</small>
                </td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
    <?php if (!$croise): ?><tr><td class="vide">Aucune donnée.</td></tr><?php endif; ?>
    </tbody>
</table>
