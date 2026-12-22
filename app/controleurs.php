<?php
// LES CONTRÔLEURS : un par page. Ils reçoivent la requête, demandent les données
// au modèle, choisissent la vue, et renvoient une réponse.
// Ici, jamais de HTML et jamais de fichier ouvert.

function accueil(array $requete): array
{
    // PROVISOIRE. Étape 3 : rendre('bientot', ['titre' => 'Accueil']).
    // Étape 4 : plus de HTML ici. classement_equipes(), puis la vue 'accueil' (fournie) avec
    //   'titre', 'nb_equipes' et 'leader' (l'équipe en tête).
    return reponse('<h1>Tournoi Podium</h1><p>Bienvenue sur le site du tournoi.</p>');
}

function classement(array $requete): array
{
    // PROVISOIRE. Étape 3 : rendre('bientot', ['titre' => 'Classement']).
    // Étape 4 : classement_equipes(), puis la vue 'classement'.
    return reponse('<h1>Classement</h1><p>Bientôt ici.</p>');
}

function fiche_equipe(array $requete, string $id): array
{
    // À FAIRE · étape 5 : une_equipe($id). null : page_404. Sinon : la vue 'equipe'.
    a_faire('fiche_equipe() dans app/controleurs.php : étape 5');
}

// Fourni.
function formulaire_inscription(array $requete): array
{
    return reponse(rendre('inscription', ['titre' => 'Inscrire une équipe', 'erreurs' => [], 'saisie' => []]));
}

function inscrire(array $requete): array
{
    // À FAIRE · étape 6
    //   - la saisie est dans $requete['formulaire'] ;
    //   - verifier_inscription() renvoie la liste des erreurs ;
    //   - des erreurs : réafficher la vue 'inscription' avec 'erreurs' et 'saisie', statut 422 ;
    //   - aucune erreur : inscrire_equipe(), puis redirection('/equipes').
    a_faire('inscrire() dans app/controleurs.php : étape 6');
}
