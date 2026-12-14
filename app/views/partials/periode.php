<form class="filtre" method="get">
    <label>Du <input type="date" name="du" value="<?= e($du) ?>"></label>
    <label>Au <input type="date" name="au" value="<?= e($au) ?>"></label>
    <button type="submit">Afficher</button>
    <span class="aide">Période : du <?= date_fr($du) ?> au <?= date_fr($au) ?></span>
</form>
