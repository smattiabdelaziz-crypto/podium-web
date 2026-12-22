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
    $formulaire = $requete['formulaire'];
    // Un champ POST peut aussi arriver sous forme de tableau.
    $saisie = [
        'nom' => is_string($formulaire['nom'] ?? null) ? $formulaire['nom'] : '',
        'ville' => is_string($formulaire['ville'] ?? null) ? $formulaire['ville'] : '',
    ];
    $erreurs = verifier_inscription($saisie);
    if ($erreurs) {
        return reponse(rendre('inscription', [
            'titre' => 'Inscrire une équipe',
            'erreurs' => $erreurs,
            'saisie' => $saisie,
        ]), 422);
    }

    inscrire_equipe($saisie['nom'], $saisie['ville']);
    return redirection('/equipes');
}
