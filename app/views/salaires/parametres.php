<div class="deux-colonnes">
<section>
    <h2>Pourcentages en vigueur</h2>
    <?php if ($actuels): ?>
        <div class="cartes">
            <div class="carte"><span class="chiffre"><?= nb($actuels['pourcentage_haut']) ?> %</span><span>si versement ≥ minimum</span></div>
            <div class="carte"><span class="chiffre"><?= nb($actuels['pourcentage_bas']) ?> %</span><span>si versement &lt; minimum</span></div>
        </div>
        <p class="aide">Depuis le <?= date_fr($actuels['date_application']) ?>.</p>
    <?php endif; ?>
    <h2>Historique</h2>
    <table>
        <thead><tr><th>Applicable à partir du</th><th class="n">% haut</th><th class="n">% bas</th></tr></thead>
        <tbody>
        <?php foreach ($historique as $h): ?>
            <tr><td><?= date_fr($h['date_application']) ?></td><td class="n"><?= nb($h['pourcentage_haut']) ?> %</td><td class="n"><?= nb($h['pourcentage_bas']) ?> %</td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<section>
    <h2>Modifier les pourcentages</h2>
    <form class="formulaire" method="post" action="<?= e(url('/salaires/parametres')) ?>">
        <label>Pourcentage si versement ≥ minimum
            <input type="number" name="pourcentage_haut" min="0" max="100" step="0.01"
                   value="<?= e(old('pourcentage_haut', $actuels['pourcentage_haut'] ?? 25)) ?>" required></label>
        <label>Pourcentage si versement &lt; minimum
            <input type="number" name="pourcentage_bas" min="0" max="100" step="0.01"
                   value="<?= e(old('pourcentage_bas', $actuels['pourcentage_bas'] ?? 8)) ?>" required></label>
        <label>Applicable à partir du
            <input type="date" name="date_application" min="<?= e(date('Y-m-d')) ?>" value="<?= e(old('date_application', date('Y-m-d'))) ?>" required></label>
        <button type="submit">Enregistrer</button>
    </form>
    <p class="aide">Chaque modification crée une nouvelle ligne datée ; les anciennes ne sont jamais modifiées.
        Les salaires des jours passés sont donc inchangés.</p>
</section>
</div>
