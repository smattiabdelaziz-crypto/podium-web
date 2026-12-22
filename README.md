# Séance 4 · On fabrique notre framework

**Module :** Algorithmique, MVC & Code · Bachelor 1 · Institut G4 Lyon
**En binôme** · PHP 8.2 ou plus, comme pour le portfolio

Dans le portfolio, chaque page PHP faisait tout : lire les données, les filtrer, afficher le HTML.
Aujourd'hui on range le code comme le fait Symfony : un modèle, des vues, des contrôleurs,
et une seule porte d'entrée pour toutes les requêtes.

Le framework s'appelle **Bouchon**. Vous l'écrivez vous-mêmes.

## Le dossier

```
podium-web/
  verifier.php        les tests, étape par étape (fourni)
  public/             LA SEULE PARTIE VISIBLE PAR LE NAVIGATEUR
    index.php           le contrôleur frontal : toutes les requêtes passent par lui
    style.css
  bouchon/            LE FRAMEWORK : il ne connaît rien au tournoi
    http.php            fabriquer une réponse
    routeur.php         trouver le bon contrôleur
    vue.php             échapper le texte, poser une vue dans le gabarit
    templates.php       notre petit Twig (étape 7)
  app/                LE SITE DU TOURNOI
    routes.php          quelle adresse appelle quel contrôleur
    controleurs.php     un contrôleur par page
    modeles.php         les données et les règles du tournoi
    vues/               le HTML de chaque page, et le gabarit commun
  data/equipes.json   les équipes
```

## Lancer

Deux terminaux, ouverts dans `podium-web/` :

```
php -S localhost:8000 -t public     → puis http://localhost:8000
php verifier.php                    → dit ce qui reste à faire
```

PHP relit vos fichiers à chaque requête : enregistrez, rafraîchissez, c'est à jour.
Une erreur ? La page affiche le message, le fichier et la ligne.

Les endroits à compléter sont marqués **`À FAIRE`**. Tant qu'une fonction n'est pas écrite,
elle appelle `a_faire()`, et le message dit laquelle.

## Les rôles

| Rôle | Fichier | Ce qu'il fait | Ce qu'il n'a **jamais** le droit de faire |
|---|---|---|---|
| **Modèle** | `app/modeles.php` | lit les données, applique les règles | contenir du HTML, lire la requête |
| **Vue** | `app/vues/*.php` | affiche les variables qu'on lui donne | ouvrir un fichier, calculer, lire la requête |
| **Contrôleur** | `app/controleurs.php` | reçoit la requête, appelle le modèle, choisit la vue | contenir du HTML, ouvrir un fichier |

## Les étapes

Chaque étape a un **critère de fin**. Quand il est atteint, passez à la suivante.

### Étape 1 · Une réponse pour toutes les adresses · 10 min
- `bouchon/http.php` : écrivez `reponse()`.
- `public/index.php` : `traiter()` renvoie une page avec un `<h1>` qui affiche le chemin demandé.

**Critère de fin :** http://localhost:8000/coucou affiche « /coucou », le terminal du serveur affiche une ligne par requête, et les 2 tests de l'étape 1 passent.

### Étape 2 · Le routeur · 20 min
- `bouchon/routeur.php` : écrivez `correspond()` (sans paramètre pour l'instant), puis `trouver()`.
- `public/index.php` : `traiter()` passe par le routeur. Aucune route : `page_404()`.

**Critère de fin :** `/` et `/equipes` s'affichent, `/coucou` répond **404** (vérifiez dans l'onglet Réseau des outils du développeur), et les tests de l'étape 2 passent.

### Étape 3 · Le gabarit · 15 min
- `bouchon/vue.php` : écrivez `e()`, puis `rendre()`.
- `app/vues/gabarit.php` : la page complète, avec le menu.
- Les deux contrôleurs et `page_404()` passent par `rendre()`.

**Critère de fin :** toutes les pages ont le même menu et la même feuille de style, et les tests de l'étape 3 passent.

### Étape 4 · Le modèle et la vue du classement · 25 min
- `app/modeles.php` : `toutes_les_equipes()`, `points()`, `classement_equipes()`.
- `app/vues/classement.php` : le tableau.
- `app/controleurs.php` : plus une seule balise HTML. Les contrôleurs appellent le modèle, puis `rendre()`.

**Critère de fin :**
- `/equipes` affiche le classement, Gerland United en tête ;
- changez un score dans `data/equipes.json`, rafraîchissez : le classement change, sans toucher au code ;
- les tests de l'étape 4 passent, y compris « chacun son rôle ».

### Étape 5 · Une route avec un paramètre · 15 min
- `correspond()` accepte un morceau entre accolades : `/equipes/{id}`.
- Ajoutez la route, puis `une_equipe()`, la vue `equipe.php` et le contrôleur `fiche_equipe()`.

**Critère de fin :** un clic sur une équipe du classement ouvre sa fiche, `/equipes/99` et `/equipes/abc` répondent **404** (pas 500), et les tests de l'étape 5 passent.

### Étape 6 · Le formulaire d'inscription · 15 min
- Ajoutez les deux routes `/inscription` (GET et POST).
- `bouchon/http.php` : `redirection()`. `app/modeles.php` : `verifier_inscription()`. Le contrôleur `inscrire()`.

**Critère de fin :**
- une saisie vide réaffiche le formulaire avec les erreurs ;
- une équipe valide apparaît dans le classement ;
- F5 juste après n'inscrit pas l'équipe une deuxième fois ;
- `php verifier.php` affiche 15/18 : il ne reste que l'étape 7.

### Étape 7 · Notre propre Twig · 30 min
Dans Symfony, on n'écrit pas `<?= e($equipe['nom']) ?>` mais `{{ equipe.nom }}`, dans un fichier `.html.twig`.
Twig traduit ce fichier en PHP une fois pour toutes, le range dans `var/cache/`, puis l'exécute.
On fait la même chose, en plus petit.

- `bouchon/templates.php` : écrivez `expression()`, puis `compiler()`. `chemin_vue()` est fourni.
- `bouchon/vue.php` : `rendre()` passe par `chemin_vue()`.
- `app/modeles.php` : `classement_equipes()` donne à chaque équipe son `rang`.
- Réécrivez la vue du classement en `app/vues/classement.html.tpl`. La ligne de tête a la classe `rang-1`.

Ce que votre moteur doit comprendre :

| Dans le modèle | Devient en PHP |
|---|---|
| `{{ equipe.nom }}` | `<?= e($equipe['nom']) ?>` : échappé, **toujours** |
| `{{ contenu\|raw }}` | `<?= $contenu ?>` : sans échappement, pour du HTML déjà fabriqué |
| `{% for equipe in equipes %}` | `<?php foreach ($equipes as $equipe): ?>` |
| `{% for adresse, texte in menu %}` | `<?php foreach ($menu as $adresse => $texte): ?>` |
| `{% if x %}` `{% else %}` `{% endif %}` `{% endfor %}` | `if`, `else`, `endif`, `endforeach` |
| `{# commentaire #}` | rien |

**Critère de fin :**
- `/equipes` s'affiche comme avant ;
- ouvrez `var/cache/classement.php` : c'est le PHP que votre moteur a fabriqué ;
- `php verifier.php` affiche 18/18.

## Bonus
1. **Le tri.** `/equipes?tri=nom` trie le classement par nom. Le paramètre est dans `$requete['params']`. Qui le lit, qui trie ?
2. **Une nouvelle page sans toucher au framework.** `/villes` : les équipes regroupées par ville. Vous ne modifiez rien dans `bouchon/`.
3. **Toutes les vues en `.html.tpl`.** La fiche d'équipe, puis le gabarit : il faut alors que `rendre()` lui passe `$menu`, et `{{ contenu|raw }}` sert enfin.
4. **`loop.index`, comme dans Twig.** Dans une boucle, `{{ loop.index }}` donne 1, 2, 3... Il faut que `compiler()` fabrique la variable `$loop` à chaque tour.
5. **La route au-dessus du contrôleur, comme Symfony.** Ajoutez à la fin de `bouchon/routeur.php` :
   ```php
   #[Attribute(Attribute::TARGET_FUNCTION)]
   class Route
   {
       public function __construct(public string $motif, public string $methode = 'GET') {}
   }

   function routes_par_attributs(): array
   {
       $routes = [];
       foreach (get_defined_functions()['user'] as $nom) {
           foreach ((new ReflectionFunction($nom))->getAttributes(Route::class) as $attribut) {
               $route = $attribut->newInstance();
               $routes[] = [$route->methode, $route->motif, $nom];
           }
       }
       return $routes;
   }
   ```
   Écrivez `#[Route('/equipes')]` juste au-dessus de `function classement(`, faites pareil pour les autres, et remplacez tout `app/routes.php` par `<?php return routes_par_attributs();`. C'est exactement la syntaxe de Symfony.
