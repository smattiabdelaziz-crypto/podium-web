<?php
// Vérifie votre framework, étape par étape. Fourni, ne pas modifier.
//
// Lancer : php verifier.php
// Chaque test répond « ok », « à faire » (fonction pas encore écrite) ou « faux » (avec la raison).
// Les tests n'ont pas besoin que le serveur tourne.

error_reporting(E_ALL);
set_error_handler(function ($niveau, $message, $fichier, $ligne) {
    throw new ErrorException($message, 0, $niveau, $fichier, $ligne);
});
require __DIR__ . '/public/index.php';

const ICI = __DIR__;
$TESTS = [];

function test(int $etape, string $nom, callable $f): void
{
    global $TESTS;
    $TESTS[] = [$etape, $nom, $f];
}

function verifie(bool $condition, string $message): void
{
    if (!$condition) {
        throw new AssertionError($message);
    }
}

function requete(string $chemin, string $methode = 'GET', array $formulaire = []): array
{
    return ['methode' => $methode, 'chemin' => $chemin, 'params' => [], 'formulaire' => $formulaire];
}

function aller(string $chemin, string $methode = 'GET', array $formulaire = []): array
{
    return traiter(requete($chemin, $methode, $formulaire));
}

/** Le code PHP d'un fichier, sans les commentaires. */
function code_sans_commentaires(string $fichier): array
{
    $code = '';
    $html = '';
    foreach (token_get_all(file_get_contents($fichier)) as $t) {
        if (is_array($t)) {
            if (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            if ($t[0] === T_INLINE_HTML || $t[0] === T_CONSTANT_ENCAPSED_STRING || $t[0] === T_ENCAPSED_AND_WHITESPACE) {
                $html .= $t[1];
            }
            $code .= $t[1];
        } else {
            $code .= $t;
        }
    }
    return [$code, $html];
}

// ------------------------------------------------------------------ Étape 1
test(1, 'reponse() fabrique une réponse', function () {
    $r = reponse('<h1>Salut</h1>');
    verifie(($r['statut'] ?? null) === 200, 'le statut par défaut est 200');
    verifie(($r['contenu'] ?? null) === '<h1>Salut</h1>', 'le contenu doit être le HTML reçu');
    verifie(isset($r['entetes']['Content-Type']), "il manque l'en-tête Content-Type");
    verifie(reponse('x', 404)['statut'] === 404, "reponse('x', 404) doit avoir le statut 404");
});
test(1, 'traiter() répond à toutes les requêtes', function () {
    $r = aller('/');
    verifie(is_array($r) && isset($r['statut'], $r['contenu']), 'traiter() doit renvoyer une réponse');
});

// ------------------------------------------------------------------ Étape 2
test(2, 'correspond() compare un motif et un chemin', function () {
    verifie(correspond('/equipes', '/equipes') === [], "correspond('/equipes', '/equipes') doit valoir []");
    verifie(correspond('/', '/') === [], "correspond('/', '/') doit valoir []");
    verifie(correspond('/equipes', '/matchs') === null, 'deux chemins différents : null');
    verifie(correspond('/equipes', '/equipes/3') === null, 'pas le même nombre de morceaux : null');
});
test(2, 'trouver() choisit le bon contrôleur', function () {
    $routes = [['GET', '/', 'a'], ['GET', '/equipes', 'b'], ['POST', '/equipes', 'c']];
    verifie(trouver($routes, 'GET', '/equipes') === ['b', []], "GET /equipes doit donner ['b', []]");
    verifie(trouver($routes, 'POST', '/equipes') === ['c', []], 'la méthode compte aussi');
    verifie(trouver($routes, 'GET', '/rien') === null, 'aucune route : null');
});
test(2, 'le site répond 200, et 404 pour une adresse inconnue', function () {
    verifie(aller('/')['statut'] === 200, '/ doit répondre 200');
    verifie(aller('/equipes')['statut'] === 200, '/equipes doit répondre 200');
    verifie(aller('/nimporte-quoi')['statut'] === 404, '/nimporte-quoi doit répondre 404');
});

// ------------------------------------------------------------------ Étape 3
test(3, 'e() échappe le HTML', function () {
    verifie(e('<script>') === '&lt;script&gt;', "e('<script>') doit donner &lt;script&gt;");
    verifie(e(12) === '12', 'e() doit aussi accepter un nombre');
});
test(3, 'rendre() pose la vue dans le gabarit', function () {
    $html = rendre('404', ['titre' => 'Essai', 'chemin' => '/essai']);
    verifie(str_contains($html, '<!DOCTYPE html>'), 'il manque <!DOCTYPE html> : le gabarit est-il appliqué ?');
    verifie(str_contains($html, '/essai'), 'le contenu de la vue doit être dans la page');
    verifie(str_contains($html, 'Essai'), 'le titre doit être dans la page');
    verifie(str_contains($html, '/style.css'), 'la page doit charger /style.css');
    verifie(str_contains($html, 'href="/equipes"'), 'le menu doit mener au classement');
});
test(3, 'toutes les pages ont le menu', function () {
    foreach (['/', '/equipes', '/nimporte-quoi'] as $chemin) {
        verifie(str_contains(aller($chemin)['contenu'], 'href="/equipes"'), "$chemin n'a pas le menu");
    }
});

// ------------------------------------------------------------------ Étape 4
test(4, 'le modèle lit les équipes et calcule les points', function () {
    verifie(count(toutes_les_equipes()) >= 6, 'toutes_les_equipes() doit lire data/equipes.json');
    verifie(points(['victoires' => 3, 'nuls' => 1, 'defaites' => 1]) === 10, '3 V et 1 N : 10 points');
    $pts = array_column(classement_equipes(), 'points');
    $tries = $pts;
    rsort($tries);
    verifie(count($pts) >= 6 && $pts === $tries, 'classement_equipes() doit trier par points, du plus grand au plus petit');
});
test(4, '/equipes affiche le classement du fichier JSON', function () {
    $html = aller('/equipes')['contenu'];
    foreach (toutes_les_equipes() as $eq) {
        verifie(str_contains($html, e($eq['nom'])), "{$eq['nom']} n'est pas dans le classement");
    }
});
test(4, 'chacun son rôle : pas de fichier ni de HTML au mauvais endroit', function () {
    [$code_c, $html_c] = code_sans_commentaires(ICI . '/app/controleurs.php');
    verifie(!preg_match('/file_get_contents|fopen|json_decode|file_put_contents/', $code_c),
        "un contrôleur n'ouvre pas de fichier : c'est le rôle du modèle");
    verifie(!str_contains($html_c, '<'), "un contrôleur ne contient pas de HTML : c'est le rôle de la vue");
    foreach (glob(ICI . '/app/vues/*.php') as $vue) {
        [$code_v] = code_sans_commentaires($vue);
        $nom = basename($vue);
        verifie(!preg_match('/file_get_contents|fopen|json_decode/', $code_v), "la vue $nom ouvre un fichier : c'est le rôle du modèle");
        verifie(!preg_match('/\$requete|\$_GET|\$_POST/', $code_v), "la vue $nom lit la requête : le contrôleur lui donne ce qu'il faut");
        verifie(!str_contains($code_v, 'points('), "la vue $nom calcule les points : c'est le rôle du modèle");
    }
});

// ------------------------------------------------------------------ Étape 5
test(5, "correspond() attrape un paramètre {id}", function () {
    verifie(correspond('/equipes/{id}', '/equipes/3') === ['id' => '3'], "'/equipes/3' doit donner ['id' => '3']");
    verifie(correspond('/equipes/{id}', '/equipes') === null, "'/equipes' ne correspond pas à '/equipes/{id}'");
});
test(5, "la fiche d'une équipe, et 404 si elle n'existe pas", function () {
    $r = aller('/equipes/3');
    verifie($r['statut'] === 200, '/equipes/3 doit répondre 200');
    verifie(str_contains($r['contenu'], 'Gerland United'), '/equipes/3 doit afficher Gerland United');
    verifie(aller('/equipes/99')['statut'] === 404, '/equipes/99 : 404, pas 500');
    verifie(aller('/equipes/abc')['statut'] === 404, '/equipes/abc : 404, pas 500');
});

// ------------------------------------------------------------------ Étape 6
test(6, 'le formulaire refuse une saisie vide', function () {
    verifie(aller('/inscription')['statut'] === 200, 'GET /inscription doit afficher le formulaire');
    $r = aller('/inscription', 'POST', ['nom' => '', 'ville' => '']);
    verifie(in_array($r['statut'], [200, 400, 422], true), 'une saisie invalide réaffiche le formulaire');
    verifie(str_contains($r['contenu'], 'obligatoire'), "le message d'erreur doit s'afficher");
});
test(6, 'une inscription valide est enregistrée, puis redirigée', function () {
    $fichier = ICI . '/data/equipes.json';
    $avant = file_get_contents($fichier);
    try {
        $r = aller('/inscription', 'POST', ['nom' => 'Les Testeurs', 'ville' => 'Lyon 8e']);
        verifie($r['statut'] === 303, "après l'enregistrement : redirection 303");
        verifie(($r['entetes']['Location'] ?? null) === '/equipes', 'la redirection mène à /equipes');
        $noms = array_column(json_decode(file_get_contents($fichier), true), 'nom');
        verifie(in_array('Les Testeurs', $noms, true), "l'équipe doit être ajoutée dans data/equipes.json");
    } finally {
        file_put_contents($fichier, $avant);   // on remet le fichier comme avant le test
    }
});

// ------------------------------------------------------------------ Étape 7
/** Compile un modèle, l'exécute avec ces variables, et renvoie le HTML obtenu. */
function executer_modele(string $source, array $variables = []): string
{
    $php = compiler($source);
    $fichier = tempnam(sys_get_temp_dir(), 'modele');
    file_put_contents($fichier, $php);
    extract($variables);
    ob_start();
    try {
        include $fichier;
    } finally {
        $html = ob_get_clean();
        unlink($fichier);
    }
    return $html;
}
test(7, 'compiler() traduit {{ }}, et échappe toujours', function () {
    verifie(executer_modele('{{ nom }}', ['nom' => '<b>']) === '&lt;b&gt;', "{{ nom }} doit afficher \$nom, échappé avec e()");
    verifie(executer_modele('{{ equipe.nom }}', ['equipe' => ['nom' => 'Les Gones']]) === 'Les Gones', "{{ equipe.nom }} doit afficher \$equipe['nom']");
    verifie(executer_modele('{{ contenu|raw }}', ['contenu' => '<b>ok</b>']) === '<b>ok</b>', '{{ contenu|raw }} affiche sans échapper');
    verifie(executer_modele('{# rien #}ok') === 'ok', '{# ... #} est un commentaire : il disparaît');
});
test(7, 'compiler() traduit for et if', function () {
    $l = [['n' => 'a'], ['n' => 'b']];
    verifie(executer_modele('{% for x in l %}{{ x.n }},{% endfor %}', ['l' => $l]) === 'a,b,', '{% for x in liste %} ... {% endfor %}');
    verifie(executer_modele('{% for k, v in m %}{{ k }}={{ v }};{% endfor %}', ['m' => ['/' => 'Accueil']]) === '/=Accueil;', '{% for cle, valeur in liste %}');
    verifie(executer_modele('{% if ok %}oui{% else %}non{% endif %}', ['ok' => false]) === 'non', '{% if %} ... {% else %} ... {% endif %}');
});
test(7, '/equipes passe par le modèle classement.html.tpl', function () {
    if (!is_file(ICI . '/app/vues/classement.html.tpl')) {
        a_faire('créez app/vues/classement.html.tpl : étape 7');
    }
    @unlink(ICI . '/var/cache/classement.php');
    $html = aller('/equipes')['contenu'];
    verifie(is_file(ICI . '/var/cache/classement.php'), "rendre() doit passer par chemin_vue() : var/cache/classement.php n'a pas été fabriqué");
    foreach (toutes_les_equipes() as $eq) {
        verifie(str_contains($html, e($eq['nom'])), "{$eq['nom']} n'est pas dans le classement");
    }
    verifie(!str_contains($html, '{{') && !str_contains($html, '{%'), 'il reste des {{ }} ou des {% %} dans la page');
});

// ------------------------------------------------------------------ Lancement
$etape_courante = null;
$reussis = 0;
foreach ($TESTS as [$etape, $nom, $f]) {
    if ($etape !== $etape_courante) {
        echo "\nÉtape $etape\n";
        $etape_courante = $etape;
    }
    try {
        $f();
        echo "  ok        $nom\n";
        $reussis++;
    } catch (AFaire $e) {
        echo "  à faire   $nom  ({$e->getMessage()})\n";
    } catch (AssertionError $e) {
        echo "  faux      $nom  : {$e->getMessage()}\n";
    } catch (Throwable $e) {
        $ou = basename($e->getFile()) . ', ligne ' . $e->getLine();
        echo "  erreur    $nom  : " . get_class($e) . ": {$e->getMessage()}  ($ou)\n";
    }
}
echo "\n$reussis/" . count($TESTS) . " tests passent.\n";
