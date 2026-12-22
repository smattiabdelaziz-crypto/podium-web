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
    // À FAIRE · étape 5 : un morceau du motif entre accolades, comme {id}, accepte
    //   n'importe quel morceau du chemin, et le range dans le tableau : ['id' => '3'].
    //   Indices : str_starts_with(), str_ends_with(), substr($m, 1, -1).
    return $motif === $chemin ? [] : null;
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
