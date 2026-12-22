<?php
// LE MODÈLE : les données du tournoi et les règles du jeu.
// Ici, jamais de HTML, jamais de requête. On lit, on calcule, on écrit les données.

const FICHIER_EQUIPES = __DIR__ . '/../data/equipes.json';

/** Toutes les équipes du fichier JSON, dans l'ordre du fichier. */
function toutes_les_equipes(): array
{
    // À FAIRE · étape 4 : file_get_contents(FICHIER_EQUIPES), puis json_decode(..., true)
    a_faire('toutes_les_equipes() dans app/modeles.php : étape 4');
}

/** Règlement du tournoi : 3 points par victoire, 1 par nul. */
function points(array $equipe): int
{
    // À FAIRE · étape 4
    a_faire('points() dans app/modeles.php : étape 4');
}

/** Les équipes triées par points, la meilleure d'abord, avec leurs points et leurs matchs joués. */
function classement_equipes(): array
{
    // À FAIRE · étape 4
    //   - ajouter à chaque équipe ses 'points' et ses matchs 'joues' (foreach avec $i) ;
    //   - trier : usort($equipes, fn($a, $b) => $b['points'] <=> $a['points']);
    //   - étape 7 : après le tri, donner à chaque équipe son 'rang' (1, 2, 3...).
    a_faire('classement_equipes() dans app/modeles.php : étape 4');
}

/** L'équipe qui a cet identifiant, ou null si elle n'existe pas. */
function une_equipe(string $id): ?array
{
    // À FAIRE · étape 5 : parcourir classement_equipes().
    //   Attention : $id arrive en texte ('3'), l'id du JSON est un nombre (3).
    a_faire('une_equipe() dans app/modeles.php : étape 5');
}

/** La liste des erreurs du formulaire. Liste vide : tout va bien. */
function verifier_inscription(array $formulaire): array
{
    // À FAIRE · étape 6
    //   - nom et ville obligatoires (pensez à trim()) ;
    //   - nom de 30 caractères au plus (mb_strlen) ;
    //   - pas deux fois la même équipe, majuscules comprises (mb_strtolower).
    a_faire('verifier_inscription() dans app/modeles.php : étape 6');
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
