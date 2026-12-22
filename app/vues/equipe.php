<?php
// Variables reçues : $equipe (avec 'points' et 'joues')
?>
<h1><?= e($equipe['nom']) ?></h1>
<p>Ville : <?= e($equipe['ville']) ?></p>
<table>
  <thead>
    <tr><th>Joués</th><th>V</th><th>N</th><th>D</th><th>Points</th></tr>
  </thead>
  <tbody>
    <tr>
      <td><?= e($equipe['joues']) ?></td>
      <td><?= e($equipe['victoires']) ?></td>
      <td><?= e($equipe['nuls']) ?></td>
      <td><?= e($equipe['defaites']) ?></td>
      <td><?= e($equipe['points']) ?></td>
    </tr>
  </tbody>
</table>
