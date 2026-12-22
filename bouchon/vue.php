<?php
// BOUCHON · vue.php : échapper le texte, et fabriquer une page à partir d'une vue et du gabarit.

const DOSSIER_VUES = __DIR__ . '/../app/vues';

/** Échappe une valeur avant de la mettre dans le HTML : < devient &lt;, etc. */
function e(mixed $valeur): string
{
    // À FAIRE · étape 3 : e('<script>') → '&lt;script&gt;'   e(12) → '12'
    //   Indice : htmlspecialchars(), comme dans le portfolio. Il veut du texte : (string) $valeur.
    a_faire('e() dans bouchon/vue.php : étape 3');
}

/**
 * Fabrique une page : la vue app/vues/$vue.php, posée dans app/vues/gabarit.php.
 * Chaque clé de $donnees devient une variable dans la vue : 'equipes' => [...] donne $equipes.
 */
function rendre(string $vue, array $donnees = []): string
{
    // À FAIRE · étape 3, dans cet ordre :
    //   1. extract($donnees);                     chaque clé devient une variable
    //   2. ob_start();                            on met de côté ce qui va s'afficher
    //   3. require DOSSIER_VUES . "/$vue.php";    la vue affiche son HTML
    //   4. $contenu = ob_get_clean();             on récupère ce HTML dans $contenu
    //   5. $titre = $donnees['titre'] ?? 'Podium';
    //   6. recommencer 2 à 4 avec gabarit.php, et renvoyer le résultat.
    // Étape 7 : remplacez les deux require par require chemin_vue($vue) et require chemin_vue('gabarit').
    a_faire('rendre() dans bouchon/vue.php : étape 3');
}
