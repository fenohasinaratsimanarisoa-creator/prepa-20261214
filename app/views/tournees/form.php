<?php include __DIR__ . '/../partials/erreurs.php'; ?>
<div class="deux-colonnes">
<form class="formulaire" method="post" action="<?= e(url('/tournees')) ?>">
    <fieldset>
        <legend>Moto et livreur</legend>
        <label>Moto
            <select name="id_moto" required>
                <option value="">— choisir —</option>
                <?php foreach ($motos as $m): ?>
                    <option value="<?= (int) $m['id_moto'] ?>" <?= old('id_moto') == $m['id_moto'] ? 'selected' : '' ?>>
                        <?= e($m['immatriculation'] . ' (' . $m['marque'] . ' ' . $m['modele'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Livreur
            <select name="id_livreur" required>
                <option value="">— choisir —</option>
                <?php foreach ($livreurs as $l): ?>
                    <option value="<?= (int) $l['id_livreur'] ?>" <?= old('id_livreur') == $l['id_livreur'] ? 'selected' : '' ?>>
                        <?= e($l['nom_complet']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </fieldset>
    <fieldset>
        <legend>Trajet</legend>
        <label>Dépôt de départ
            <select name="id_depot" required>
                <option value="">— choisir —</option>
                <?php foreach ($depots as $d): ?>
                    <option value="<?= (int) $d['id_depot'] ?>" <?= old('id_depot') == $d['id_depot'] ? 'selected' : '' ?>><?= e($d['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Zone de livraison
            <select name="id_zone" required>
                <option value="">— choisir —</option>
                <?php foreach ($zones as $z): ?>
                    <option value="<?= (int) $z['id_zone'] ?>" <?= old('id_zone') == $z['id_zone'] ? 'selected' : '' ?>><?= e($z['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </fieldset>
    <fieldset>
        <legend>Horaires</legend>
        <label>Date et heure de début
            <input type="datetime-local" name="date_debut" value="<?= e(old('date_debut')) ?>" required>
        </label>
        <label>Date et heure de fin
            <input type="datetime-local" name="date_fin" value="<?= e(old('date_fin')) ?>" required>
        </label>
    </fieldset>
    <fieldset>
        <legend>Montants (Ariary)</legend>
        <label>Recette (frais de livraison encaissés)
            <input type="number" name="recette" min="0" step="100" value="<?= e(old('recette')) ?>" required>
        </label>
        <label>Carburant
            <input type="number" name="carburant" min="0" step="100" value="<?= e(old('carburant')) ?>" required>
        </label>
    </fieldset>
    <button type="submit">Enregistrer la tournée</button>
</form>
<aside class="encart">
    <h2>Règles contrôlées</h2>
    <ul>
        <li>La fin est postérieure au début, le même jour.</li>
        <li>Un livreur garde la même moto toute la journée : il peut en changer d'un jour à l'autre, jamais en cours de tournée.</li>
        <li>Une moto n'a qu'un seul livreur par jour.</li>
        <li>Pas de chevauchement avec une autre tournée de la même moto ou du même livreur.</li>
        <li>Une moto en panne ce jour-là ne peut pas rouler.</li>
    </ul>
    <h2>Distances</h2>
    <table class="compact">
        <thead><tr><th>Dépôt</th><th>Zone</th><th class="n">Km</th></tr></thead>
        <tbody><?php foreach ($distances as $d): ?>
            <tr><td><?= e($d['depot']) ?></td><td><?= e($d['zone']) ?></td><td class="n"><?= nb($d['km'], 1) ?></td></tr>
        <?php endforeach; ?></tbody>
    </table>
</aside>
</div>
