<?php
// BOUCHON · routeur.php : à partir de l'adresse demandée, trouver le contrôleur à appeler.

/**
 * Compare un motif de route et un chemin.
 *
 * correspond('/equipes', '/equipes')         → []
 * correspond('/equipes/{id}', '/equipes/3')  → ['id' => '3']
 * correspond('/equipes', '/matchs')          → null   (ne correspond pas)
 */
function correspond(string $motif, string $chemin): ?array
{
    $morceaux = explode('/', $motif);
    $valeurs = explode('/', $chemin);
    if (count($morceaux) !== count($valeurs)) {
        return null;
    }

    $parametres = [];
    foreach ($morceaux as $i => $morceau) {
        $valeur = $valeurs[$i];
        if (str_starts_with($morceau, '{') && str_ends_with($morceau, '}')) {
            if ($valeur === '') {
                return null;
            }
            // Retirer les accolades pour obtenir le nom du paramètre.
            $nom = substr($morceau, 1, -1);
            $parametres[$nom] = $valeur;
        } elseif ($morceau !== $valeur) {
            return null;
        }
    }
    return $parametres;
}

/** Parcourt la table des routes, renvoie [controleur, parametres] ou null. */
function trouver(array $routes, string $methode, string $chemin): ?array
{
    foreach ($routes as [$methode_route, $motif, $controleur]) {
        if ($methode_route !== $methode) {
            continue;
        }
        $parametres = correspond($motif, $chemin);
        if ($parametres !== null) {
            return [$controleur, $parametres];
        }
    }
    return null;
}
