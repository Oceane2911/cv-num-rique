<?php

$error = [];
$card = new Models\Card();
$cards = $card -> getAll();

render('index', false, [
	'error' => $error,
	'cards'=> $cards
]);
