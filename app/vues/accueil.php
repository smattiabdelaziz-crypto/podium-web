<?php // Variables reçues : $nb_equipes, $leader ?>
<h1>Tournoi Podium</h1>
<p><?= $nb_equipes ?> équipes inscrites.</p>
<p class="carte">En tête : <strong><?= e($leader['nom']) ?></strong>, <?= $leader['points'] ?> points</p>
<p><a href="/equipes">Voir le classement</a></p>
