<?php
// BOUCHON · http.php : fabriquer une réponse HTTP. Une réponse, c'est un code, des en-têtes et un contenu.

/** Une page HTML, avec son code de statut (200 par défaut). */
function reponse(string $contenu, int $statut = 200): array
{
    // À FAIRE · étape 1. reponse('<h1>Salut</h1>') doit renvoyer :
    //   ['statut' => 200, 'entetes' => ['Content-Type' => 'text/html; charset=utf-8'], 'contenu' => '<h1>Salut</h1>']
    a_faire('reponse() dans bouchon/http.php : étape 1');
}

/** Demande au navigateur d'aller sur une autre adresse (code 303). */
function redirection(string $adresse): array
{
    // À FAIRE · étape 6 : statut 303, un en-tête 'Location' qui contient l'adresse, un contenu vide.
    a_faire('redirection() dans bouchon/http.php : étape 6');
}

/** La page renvoyée quand aucune route ne correspond. */
function page_404(string $chemin): array
{
    // PROVISOIRE. À FAIRE · étape 3 : poser cette page dans le gabarit, avec
    //   rendre('404', ['titre' => 'Page introuvable', 'chemin' => $chemin])
    return reponse("<h1>404</h1><p>Rien à l'adresse $chemin.</p>", 404);
}


// ------------------------------------------------------------------ Fourni, ne pas modifier

/** Une fonction pas encore écrite. */
class AFaire extends LogicException {}

function a_faire(string $quoi): never
{
    throw new AFaire($quoi);
}

/** La requête HTTP en cours, rangée dans un tableau. */
function requete_courante(): array
{
    return [
        'methode' => $_SERVER['REQUEST_METHOD'],
        'chemin' => parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
        'params' => $_GET,
        'formulaire' => $_POST,
    ];
}

/** Envoie au navigateur la réponse fabriquée par traiter(). */
function envoyer(array $reponse): void
{
    http_response_code($reponse['statut']);
    foreach ($reponse['entetes'] ?? [] as $nom => $valeur) {
        header("$nom: $valeur");
    }
    echo $reponse['contenu'];
}

/** Lit la requête, appelle traiter(), envoie la réponse. Une erreur s'affiche dans la page. */
function executer(): void
{
    try {
        $reponse = traiter(requete_courante());
    } catch (AFaire $e) {
        $reponse = ['statut' => 500, 'entetes' => [],
            'contenu' => '<h1>À FAIRE</h1><p>' . htmlspecialchars($e->getMessage()) . '</p><p>Cette fonction n’est pas encore écrite.</p>'];
    } catch (Throwable $e) {
        $ou = basename($e->getFile()) . ', ligne ' . $e->getLine();
        $reponse = ['statut' => 500, 'entetes' => [],
            'contenu' => '<h1>Erreur 500 : un bug dans le code</h1><p><strong>' . htmlspecialchars($e->getMessage())
                . '</strong></p><p>' . htmlspecialchars($ou) . '</p><pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>'];
    }
    if (!is_array($reponse) || !isset($reponse['statut'], $reponse['contenu'])) {
        $reponse = ['statut' => 500, 'entetes' => [], 'contenu' => '<h1>traiter() doit renvoyer une réponse</h1>'];
    }
    envoyer($reponse);
}
