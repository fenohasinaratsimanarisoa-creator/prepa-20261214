<?php include __DIR__ . '/../partials/erreurs.php'; ?>
<div class="deux-colonnes large-gauche">
<section>
    <h2>Historique des pannes</h2>
    <table>
        <thead><tr><th>Moto</th><th>Début</th><th>Fin</th><th class="n">Jours</th><th>Description</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($pannes as $p): ?>
            <tr>
                <td><?= e($p['immatriculation']) ?></td>
                <td><?= date_fr($p['date_debut']) ?></td>
                <td><?= $p['date_fin'] ? date_fr($p['date_fin']) : '<span class="badge">en cours</span>' ?></td>
                <td class="n"><?= (int) $p['nb_jours'] ?></td>
                <td><?= e($p['description']) ?></td>
                <td class="actions">
                    <?php if (!$p['date_fin']): ?>
                        <form method="post" action="<?= e(url('/pannes/' . (int) $p['id_panne'] . '/terminer')) ?>">
                            <input type="date" name="date_fin" value="<?= e(date('Y-m-d')) ?>" min="<?= e($p['date_debut']) ?>" required>
                            <button type="submit">Clôturer</button>
                        </form>
                    <?php endif; ?>
                    <form method="post" action="<?= e(url('/pannes/' . (int) $p['id_panne'] . '/supprimer')) ?>"
                          onsubmit="return confirm('Supprimer cette panne ?');">
                        <button class="lien-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$pannes): ?><tr><td colspan="6" class="vide">Aucune panne enregistrée.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>
<section>
    <h2>Saisir une période de panne</h2>
    <form class="formulaire" method="post" action="<?= e(url('/pannes')) ?>">
        <label>Moto
            <select name="id_moto" required>
                <option value="">— choisir —</option>
                <?php foreach ($motos as $m): ?>
                    <option value="<?= (int) $m['id_moto'] ?>" <?= old('id_moto') == $m['id_moto'] ? 'selected' : '' ?>><?= e($m['immatriculation']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Date de début <input type="date" name="date_debut" value="<?= e(old('date_debut')) ?>" required></label>
        <label>Date de fin <small>(vide si la panne est en cours)</small>
            <input type="date" name="date_fin" value="<?= e(old('date_fin')) ?>"></label>
        <label>Description <input type="text" name="description" maxlength="255" value="<?= e(old('description')) ?>"></label>
        <button type="submit">Enregistrer la panne</button>
    </form>
    <p class="aide">Contrôles : fin ≥ début, pas de chevauchement avec une autre panne de la même moto,
        et aucune tournée déjà enregistrée pour cette moto pendant la période.</p>
</section>
</div>
