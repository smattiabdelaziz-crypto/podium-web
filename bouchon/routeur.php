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
    // À FAIRE · étape 2 : sans paramètre. Même chemin : []. Sinon : null.
    //   Indice : explode('/', trim('/equipes/3', '/')) donne ['equipes', '3'].
    //   Comparez les morceaux du motif et du chemin, un par un.
    // À FAIRE · étape 5 : un morceau du motif entre accolades, comme {id}, accepte
    //   n'importe quel morceau du chemin, et le range dans le tableau : ['id' => '3'].
    //   Indices : str_starts_with(), str_ends_with(), substr($m, 1, -1).
    a_faire('correspond() dans bouchon/routeur.php : étape 2');
}

/** Parcourt la table des routes, renvoie [controleur, parametres] ou null. */
function trouver(array $routes, string $methode, string $chemin): ?array
{
    // À FAIRE · étape 2
    //   $routes est une liste de [methode, motif, controleur].
    //   Une route convient si la méthode est la même ET si correspond() ne renvoie pas null.
    a_faire('trouver() dans bouchon/routeur.php : étape 2');
}
