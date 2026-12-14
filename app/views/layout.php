<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> · <?= e(Flight::get('config')['app']['nom']) ?></title>
    <link rel="stylesheet" href="<?= e(url('/assets/style.css')) ?>">
</head>
<body>
<header class="entete">
    <a class="marque" href="<?= e(url('/')) ?>">🏍️ <?= e(Flight::get('config')['app']['nom']) ?></a>
    <nav class="menu">
        <a class="<?= actif('/') ?>" href="<?= e(url('/')) ?>">Accueil</a>
        <div class="groupe <?= actif('/tournees') ?>">
            <span>Tournées</span>
            <div class="sous-menu">
                <a href="<?= e(url('/tournees/nouvelle')) ?>">Saisir une tournée</a>
                <a href="<?= e(url('/tournees')) ?>">Tournées par jour</a>
            </div>
        </div>
        <div class="groupe <?= actif('/rentabilite') ?>">
            <span>Rentabilité</span>
            <div class="sous-menu">
                <a href="<?= e(url('/rentabilite/journalier')) ?>">1. Liste journalière motos / livreurs</a>
                <a href="<?= e(url('/rentabilite/motos')) ?>">2. Bénéfice par moto</a>
                <a href="<?= e(url('/rentabilite/jours')) ?>">3. Bénéfice par jour</a>
                <a href="<?= e(url('/rentabilite/meilleures')) ?>">4. Tournées les plus rentables</a>
            </div>
        </div>
        <div class="groupe <?= actif('/pannes') ?>">
            <span>Pannes</span>
            <div class="sous-menu">
                <a href="<?= e(url('/pannes')) ?>">Saisie des pannes</a>
                <a href="<?= e(url('/pannes/disponibles')) ?>">1. Motos disponibles</a>
                <a href="<?= e(url('/pannes/taux')) ?>">2. Taux de pannes</a>
            </div>
        </div>
        <div class="groupe <?= actif('/salaires') ?>">
            <span>Salaires</span>
            <div class="sous-menu">
                <a href="<?= e(url('/salaires')) ?>">Salaire journalier</a>
                <a href="<?= e(url('/salaires/minimums')) ?>">Versement minimum</a>
                <a href="<?= e(url('/salaires/parametres')) ?>">Pourcentages</a>
            </div>
        </div>
    </nav>
</header>
<main class="contenu">
    <h1><?= e($titre) ?></h1>
    <?php foreach (($flashes ?? []) as $f): ?>
        <div class="alerte alerte-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<footer class="pied">TP S3 · Préparation examen décembre 2026 · PHP Flight MVC + MySQL<br>
    Réalisé par <?= e(implode(' et ', Flight::get('config')['app']['auteurs'])) ?></footer>
</body>
</html>
