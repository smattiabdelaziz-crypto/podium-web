<?php // Variables reçues : $equipes (déjà triées, avec 'points' et 'joues') ?>
<h1>Classement</h1>
<table>
  <thead>
    <tr><th>Rang</th><th>Équipe</th><th>Joués</th><th>Points</th></tr>
  </thead>
  <tbody>
    <?php foreach ($equipes as $i => $equipe): ?>
      <tr class="<?= $i === 0 ? 'leader' : '' ?>">
        <td><?= e($i + 1) ?></td>
        <td><a href="/equipes/<?= e($equipe['id']) ?>"><?= e($equipe['nom']) ?></a></td>
        <td class="num"><?= e($equipe['joues']) ?></td>
        <td class="num"><?= e($equipe['points']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
