<div class="deux-colonnes">
<section>
    <h2>Minimum en vigueur aujourd'hui</h2>
    <table>
        <thead><tr><th>Moto</th><th class="n">Versement minimum</th><th>Depuis le</th></tr></thead>
        <tbody>
        <?php foreach ($actuels as $a): ?>
            <tr><td><?= e($a['immatriculation']) ?></td>
                <td class="n"><?= $a['montant'] === null ? 'non défini' : ar($a['montant']) ?></td>
                <td><?= date_fr($a['depuis']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <h2>Historique</h2>
    <table>
        <thead><tr><th>Moto</th><th class="n">Montant</th><th>Applicable à partir du</th></tr></thead>
        <tbody>
        <?php foreach ($historique as $h): ?>
            <tr><td><?= e($h['immatriculation']) ?></td><td class="n"><?= ar($h['montant']) ?></td><td><?= date_fr($h['date_application']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<section>
    <h2>Saisir un versement minimum</h2>
    <form class="formulaire" method="post" action="<?= e(url('/salaires/minimums')) ?>">
        <label>Moto
            <select name="id_moto" required>
                <option value="">— choisir —</option>
                <?php foreach ($motos as $m): ?>
                    <option value="<?= (int) $m['id_moto'] ?>" <?= old('id_moto') == $m['id_moto'] ? 'selected' : '' ?>><?= e($m['immatriculation']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Versement minimum journalier (Ar)
            <input type="number" name="montant" min="0" step="500" value="<?= e(old('montant')) ?>" required></label>
        <label>Applicable à partir du
            <input type="date" name="date_application" min="<?= e(date('Y-m-d')) ?>" value="<?= e(old('date_application', date('Y-m-d'))) ?>" required></label>
        <button type="submit">Enregistrer</button>
    </form>
    <p class="aide">Le nouveau minimum s'applique à partir de la date choisie (aujourd'hui ou plus tard) :
        les salaires des jours précédents restent calculés avec l'ancien minimum.</p>
</section>
</div>
