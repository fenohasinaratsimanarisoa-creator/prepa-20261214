<div class="alerte alerte-erreur"><?= e($message) ?></div>
<p>Vérifiez que la base <code>cooperative_moto</code> est créée (<code>sql/create_tables.sql</code> puis
<code>sql/insert_data.sql</code>) et que MySQL est démarré. Les paramètres de connexion sont dans
<code>app/config/config.php</code>.</p>
<p><a class="bouton" href="<?= e(url('/')) ?>">Retour à l'accueil</a></p>
