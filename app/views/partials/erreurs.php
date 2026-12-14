<?php if (!empty($erreurs)): ?>
    <div class="alerte alerte-erreur">
        <strong>L'enregistrement a été refusé :</strong>
        <ul><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>
