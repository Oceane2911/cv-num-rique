<?php ob_start() ?>
<div id="eventList">
	<h2 class="title">
		Mes Projet
	</h2>

	<?php foreach ($cards as $card): ?>
		<?php component("card_project", [
			"card" => $card
		]); ?>

	<?php endforeach; ?>
</div>
<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>