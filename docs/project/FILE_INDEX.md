# Index complémentaire au [plan des dossiers](../../README.md#le-dossier)

- `public/index.php` charge Bouchon et les modules de Podium. `public/style.css` habille les pages.
- `bouchon/` regroupe les réponses et requêtes (`http.php`), la correspondance des routes (`routeur.php`), le rendu (`vue.php`) et la compilation (`templates.php`).
- `app/routes.php` associe méthodes et chemins aux fonctions de `controleurs.php`. Le modèle `modeles.php` utilise `data/equipes.json`.
- `app/vues/gabarit.php` entoure les vues PHP `accueil`, `equipe`, `inscription`, `404` et `bientot`. Pour le classement, `classement.html.tpl` est compilé en priorité sur la vue PHP de l'étape 4.
- `verifier.php` charge le point d'entrée en ligne de commande et teste les sept étapes.
