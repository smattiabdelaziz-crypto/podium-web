<?php
// LE CONTRÔLEUR FRONTAL : toutes les requêtes passent par ici.
//
// php -S localhost:8000 -t public
// Le serveur de PHP sert directement les fichiers qui existent (style.css).
// Pour toute autre adresse (/equipes, /equipes/3...), il exécute ce fichier.

require __DIR__ . '/../bouchon/http.php';
require __DIR__ . '/../bouchon/routeur.php';
require __DIR__ . '/../bouchon/vue.php';
require __DIR__ . '/../bouchon/templates.php';
require __DIR__ . '/../app/modeles.php';
require __DIR__ . '/../app/controleurs.php';

function traiter(array $requete): array
{
    // À FAIRE · étape 1 : renvoyer reponse(...) avec un <h1> qui affiche le chemin demandé.
    // À FAIRE · étape 2 : remplacer par le routeur.
    //   - $routes = require __DIR__ . '/../app/routes.php';
    //   - trouver($routes, methode, chemin) renvoie [$controleur, $parametres] ou null ;
    //   - null : renvoyer page_404(chemin) ;
    //   - sinon : renvoyer $controleur($requete, ...$parametres);
    a_faire('traiter() dans public/index.php : étape 1');
}

// Fourni : lit la vraie requête, appelle traiter(), envoie la réponse au navigateur.
if (PHP_SAPI !== 'cli') {
    executer();
}
