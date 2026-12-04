<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="assets/css/style.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="assets/css/<?= $css ?>.css">
	<?php } ?>
	<title>Document<?= isset($title) ? ' - ' . $title : '' ?></title>
</head>

<body>

    <?php renderTemplate('partials/header'); ?>

	<main>
		<?= $content ?>
	</main>

    <?php renderTemplate('partials/footer'); ?>

    <?php if (!empty($js)) { ?>
        <script src="assets/js/<?= $js ?>.js"></script>+
	<?php } ?>
</body>

</html>