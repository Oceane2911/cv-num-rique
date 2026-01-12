<?php ob_start() ?>

<h1>Bienvenue sur mon Portfolio</h1>
<div class="carrousel">
	<!-- création des boutons -->
	<button class="btn" id="prev">&#10096;</button>
	<button class="btn" id="next">&#10097;</button>

	<!-- mise en place des photos présentes dans le carrousel -->
	<ul class="car">
		<li class="slide active">
			<img src="../assets/img/td-glacier.png" alt="image carousel">
		</li>
		<li class="slide">
			<img src="../assets/img/projet-JS.png" alt="image carousel">
		</li>

	</ul>
</div>
<div class="presentation">
	<div class="presentation-content">
		<div class="right">
			<h2>Qui suis-je ?</h2>
			<p>
				Etudiante en 2ème Année à la Manu Compiègne. Je suis passionnée par la création de sites web et la création d’applications. Je suis à la recherche d’un stage de développeuse web à partir du 27 avril de minimum 3 mois et une alternance pour septembre 2026.
			</p>
			<a href="">En lire plus &#x2192;</a>
		</div>
		<div class="left">
			<img src="" alt="photo moi">
		</div>
	</div>
</div>
<div class="other">
	<div class="right">
		<h2>Langue</h2>
		<ul>
			<li>
				Français : Langue maternelle
			</li>
			<li>
				Anglais : niveau B1
			</li>
			<li>
				Espagnol : niveau A2
			</li>
		</ul>
	</div>
	<div class="left">
		<h2>Centre d'intérêt</h2>
		<ul>
			<li>
				Lecture japonnaise / fantastique 
			</li>
			<li>
				Musique
			</li>
			<li>
				Culture étrangère
			</li>
		</ul>
	</div>
</div>
<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'js' => 'carrousel',
	'content' => ob_get_clean(),
]);
?>