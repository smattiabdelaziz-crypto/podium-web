<?php
// BOUCHON · vue.php : échapper le texte, et fabriquer une page à partir d'une vue et du gabarit.

const DOSSIER_VUES = __DIR__ . '/../app/vues';

/** Échappe une valeur avant de la mettre dans le HTML : < devient &lt;, etc. */
function e(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Fabrique une page : la vue app/vues/$vue.php, posée dans app/vues/gabarit.php.
 * Chaque clé de $donnees devient une variable dans la vue : 'equipes' => [...] donne $equipes.
 */
function rendre(string $vue, array $donnees = []): string
{
    // Les clés deviennent des variables sans écraser celles de la fonction.
    extract($donnees, EXTR_SKIP);

    // Capturer le HTML de la vue pour le placer dans le gabarit.
    ob_start();
    require DOSSIER_VUES . "/$vue.php";
    $contenu = ob_get_clean();

    $titre = $donnees['titre'] ?? 'Podium';
    ob_start();
    require DOSSIER_VUES . '/gabarit.php';
    return ob_get_clean();
}
