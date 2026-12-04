<?php ob_start() ?>
<h1>404</h1>

<?php if (!empty($error)) : ?>
	<p><?= $error ?></p>
<?php endif; ?>

<a href="/">Retour à l'accueil</a>

<?php
renderTemplate('layout', [
	'title' => 'Error',
	'css' => '404',
	'content' => ob_get_clean(),
]);
?>