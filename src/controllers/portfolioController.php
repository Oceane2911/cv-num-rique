<?php

$error = [];
$card = new Models\Card();
$cards = $card -> getAll();

render('portfolio', false, [
	'error' => $error,
	'cards'=> $cards
]);
