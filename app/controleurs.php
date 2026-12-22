<?php
// LES CONTRÔLEURS : un par page. Ils reçoivent la requête, demandent les données
// au modèle, choisissent la vue, et renvoient une réponse.
// Ici, jamais de HTML et jamais de fichier ouvert.

function accueil(array $requete): array
{
    $equipes = classement_equipes();
    return reponse(rendre('accueil', [
        'titre' => 'Accueil',
        'nb_equipes' => count($equipes),
        'leader' => $equipes[0],
    ]));
}

function classement(array $requete): array
{
    return reponse(rendre('classement', [
        'titre' => 'Classement',
        'equipes' => classement_equipes(),
    ]));
}

function fiche_equipe(array $requete, string $id): array
{
    $equipe = une_equipe($id);
    if ($equipe === null) {
        return page_404($requete['chemin']);
    }

    return reponse(rendre('equipe', ['titre' => $equipe['nom'], 'equipe' => $equipe]));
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
