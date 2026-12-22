<?php // Variables reçues : $erreurs (liste de messages), $saisie (ce qui a été tapé) ?>
<h1>Inscrire une équipe</h1>
<?php if ($erreurs): ?>
  <ul class="erreurs">
    <?php foreach ($erreurs as $erreur): ?>
      <li><?= e($erreur) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<form method="post" action="/inscription">
  <p><label for="nom">Nom</label> <input id="nom" name="nom" value="<?= e($saisie['nom'] ?? '') ?>"></p>
  <p><label for="ville">Ville</label> <input id="ville" name="ville" value="<?= e($saisie['ville'] ?? '') ?>"></p>
  <p><button>Inscrire</button></p>
</form>
