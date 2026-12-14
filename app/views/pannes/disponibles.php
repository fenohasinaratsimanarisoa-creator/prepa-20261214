<form class="filtre" method="get">
    <label>Date <input type="date" name="date" value="<?= e($jour) ?>"></label>
    <button type="submit">Afficher</button>
</form>
<div class="deux-colonnes">
<section>
    <h2>✅ Motos disponibles (<?= count($disponibles) ?>)</h2>
    <table>
        <thead><tr><th>Immatriculation</th><th>Marque</th><th>Modèle</th></tr></thead>
        <tbody>
        <?php foreach ($disponibles as $m): ?>
            <tr><td><?= e($m['immatriculation']) ?></td><td><?= e($m['marque']) ?></td><td><?= e($m['modele']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$disponibles): ?><tr><td colspan="3" class="vide">Aucune moto disponible.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>
<section>
    <h2>⛔ Motos en panne (<?= count($enPanne) ?>)</h2>
    <table>
        <thead><tr><th>Immatriculation</th><th>Du</th><th>Au</th><th>Description</th></tr></thead>
        <tbody>
        <?php foreach ($enPanne as $p): ?>
            <tr><td><?= e($p['immatriculation']) ?></td><td><?= date_fr($p['date_debut']) ?></td>
                <td><?= $p['date_fin'] ? date_fr($p['date_fin']) : 'en cours' ?></td><td><?= e($p['description']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$enPanne): ?><tr><td colspan="4" class="vide">Aucune moto en panne.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>
</div>
