<?php
// LE MODÈLE : les données du tournoi et les règles du jeu.
// Ici, jamais de HTML, jamais de requête. On lit, on calcule, on écrit les données.

const FICHIER_EQUIPES = __DIR__ . '/../data/equipes.json';

/** Toutes les équipes du fichier JSON, dans l'ordre du fichier. */
function toutes_les_equipes(): array
{
    $json = file_get_contents(FICHIER_EQUIPES);
    return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
}

/** Règlement du tournoi : 3 points par victoire, 1 par nul. */
function points(array $equipe): int
{
    return 3 * $equipe['victoires'] + $equipe['nuls'];
}

/** Les équipes triées par points, la meilleure d'abord, avec leurs points et leurs matchs joués. */
function classement_equipes(): array
{
    $equipes = toutes_les_equipes();
    foreach ($equipes as $i => $equipe) {
        $equipes[$i]['points'] = points($equipe);
        $equipes[$i]['joues'] = $equipe['victoires'] + $equipe['nuls'] + $equipe['defaites'];
    }

    usort($equipes, fn($a, $b) => $b['points'] <=> $a['points']);
    foreach ($equipes as $i => $equipe) {
        $equipes[$i]['rang'] = $i + 1;
    }
    return $equipes;
}

/** L'équipe qui a cet identifiant, ou null si elle n'existe pas. */
function une_equipe(string $id): ?array
{
    foreach (classement_equipes() as $equipe) {
        if ((string) $equipe['id'] === $id) {
            return $equipe;
        }
    }
    return null;
}

/** La liste des erreurs du formulaire. Liste vide : tout va bien. */
function verifier_inscription(array $formulaire): array
{
    $nom = trim($formulaire['nom'] ?? '');
    $ville = trim($formulaire['ville'] ?? '');
    $erreurs = [];

    if (!mb_check_encoding([$nom, $ville], 'UTF-8')) {
        $erreurs[] = 'Le nom et la ville doivent être en UTF-8.';
    } elseif ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($nom) > 30) {
        $erreurs[] = 'Le nom est limité à 30 caractères.';
    } else {
        foreach (toutes_les_equipes() as $equipe) {
            if (mb_strtolower($nom) === mb_strtolower($equipe['nom'])) {
                $erreurs[] = 'Cette équipe est déjà inscrite.';
                break;
            }
        }
    }

    if ($ville === '') {
        $erreurs[] = 'La ville est obligatoire.';
    }
    return $erreurs;
}

/** Fourni. Ajoute une équipe sans match joué, et renvoie son identifiant. */
function inscrire_equipe(string $nom, string $ville): int
{
    $equipes = toutes_les_equipes();
    $nouvel_id = max(array_column($equipes, 'id') ?: [0]) + 1;
    $equipes[] = ['id' => $nouvel_id, 'nom' => trim($nom), 'ville' => trim($ville),
                  'victoires' => 0, 'nuls' => 0, 'defaites' => 0];
    file_put_contents(FICHIER_EQUIPES, json_encode($equipes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    return $nouvel_id;
}
