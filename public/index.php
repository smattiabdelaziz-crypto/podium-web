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
    $routes = require __DIR__ . '/../app/routes.php';
    $route = trouver($routes, $requete['methode'], $requete['chemin']);
    if ($route === null) {
        return page_404($requete['chemin']);
    }

    [$controleur, $parametres] = $route;
    return $controleur($requete, ...$parametres);
}

// Fourni : lit la vraie requête, appelle traiter(), envoie la réponse au navigateur.
if (PHP_SAPI !== 'cli') {
    executer();
}
