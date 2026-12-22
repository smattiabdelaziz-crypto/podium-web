<h1>Classement</h1>
<table>
  <thead>
    <tr><th>Rang</th><th>Équipe</th><th>Joués</th><th>Points</th></tr>
  </thead>
  <tbody>
    {% for equipe in equipes %}
      <tr class="rang-{{ equipe.rang }}">
        <td>{{ equipe.rang }}</td>
        <td><a href="/equipes/{{ equipe.id }}">{{ equipe.nom }}</a></td>
        <td class="num">{{ equipe.joues }}</td>
        <td class="num">{{ equipe.points }}</td>
      </tr>
    {% endfor %}
  </tbody>
</table>
