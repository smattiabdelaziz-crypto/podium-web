# Podium

Projet pédagogique PHP 8.2+ (8.6.0 en local, extensions JSON et mbstring).
Depuis la racine, lancer `php -S localhost:8000 -t public`, puis dans un autre
terminal `php verifier.php`. Vérifier la syntaxe avec `php -l fichier.php`.

Garder les noms français, les signatures et les fonctions fournies.
Seul `public/` est exposé. Bouchon reste générique. Dans `app/`, le modèle
lit et calcule, le contrôleur choisit la vue, la vue affiche et échappe le texte.
Le vérificateur rétablit le JSON après son test d'inscription. Ne pas écrire
dans ce fichier pendant les tests. Ne jamais versionner le cache.

Voir le [README](README.md), le [plan](docs/project/PLAN.md),
le [suivi](docs/project/TASKS.md) et l'[index](docs/project/FILE_INDEX.md).
