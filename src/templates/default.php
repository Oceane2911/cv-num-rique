<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="assets/css/style.css">
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="assets/css/<?= $css ?>.css">
	<?php } ?>
	<title>Document<?= isset($title) ? ' - ' . $title : '' ?></title>
</head>

<body>
	<nav class="navbar">

		<a href="/index">
			<h1>Acceuil</h1>
		</a>
		<a href="/portfolio">
			<h1>Portfolio</h1>
		</a>
		<a href="#">
			<h1>Qui suis-je ?</h1>
		</a>


	</nav>
	<main>
		<?= $content ?>
	</main>

</body>
<?php if (!empty($js)) { ?>
    <script src="assets/js/<?= $js ?>.js"></script>
<?php } ?>

</html>