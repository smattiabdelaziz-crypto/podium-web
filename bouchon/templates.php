<?php
// BOUCHON · templates.php : notre petit Twig.
// Un modèle .html.tpl est traduit en PHP une seule fois, rangé dans var/cache/, puis exécuté.
// C'est exactement ce que fait Twig : il compile chaque .html.twig en une classe PHP dans var/cache/.

const DOSSIER_CACHE = __DIR__ . '/../var/cache';

/**
 * Traduit une expression du modèle en PHP.
 *   nom          → $nom
 *   equipe.nom   → $equipe['nom']
 */
function expression(string $texte): string
{
    // Seuls les noms et les accès par points sont autorisés.
    if (!preg_match('/^[a-zA-Z]+(?:\.[a-zA-Z]+)*$/D', $texte)) {
        throw new InvalidArgumentException('Expression de template invalide.');
    }

    $morceaux = explode('.', $texte);
    $php = '$' . array_shift($morceaux);
    foreach ($morceaux as $cle) {
        $php .= "['$cle']";
    }
    return $php;
}

/**
 * Traduit un modèle en PHP.
 *   {{ x }}                      → <?= e(x) ?>          échappé, toujours
 *   {{ x|raw }}                  → <?= x ?>               pas échappé : du HTML déjà fabriqué
 *   {% for x in liste %}         → foreach ($liste as $x)
 *   {% for cle, x in liste %}    → foreach ($liste as $cle => $x)
 *   {% endfor %}, {% if x %}, {% else %}, {% endif %}
 *   {# commentaire #}            → disparaît
 */
function compiler(string $source): string
{
    $php = preg_replace('/\{#.*?#\}/s', '', $source);

    // Les valeurs sont échappées par défaut. Réserver |raw au HTML déjà construit.
    $php = preg_replace_callback('/\{\{\s*(.*?)\s*(\|raw)?\s*\}\}/', function ($m) {
        $valeur = expression($m[1]);
        if (isset($m[2])) {
            return '<?= ' . $valeur . ' ?>';
        }
        return '<?= e(' . $valeur . ') ?>';
    }, $php);

    // La clé est facultative dans une boucle.
    $boucle = '/\{%\s*for\s+(?:([a-zA-Z]+)\s*,\s*)?([a-zA-Z]+)\s+in\s+(.+?)\s*%\}/';
    $php = preg_replace_callback($boucle, function ($m) {
        $cle = $m[1] === '' ? '' : expression($m[1]) . ' => ';
        $valeur = expression($m[2]);
        $liste = expression($m[3]);
        return '<?php foreach (' . $liste . ' as ' . $cle . $valeur . '): ?>';
    }, $php);

    $php = preg_replace_callback('/\{%\s*if\s+(.+?)\s*%\}/', function ($m) {
        return '<?php if (' . expression($m[1]) . '): ?>';
    }, $php);
    $php = preg_replace('/\{%\s*else\s*%\}/', '<?php else: ?>', $php);
    $php = preg_replace('/\{%\s*endif\s*%\}/', '<?php endif; ?>', $php);
    return preg_replace('/\{%\s*endfor\s*%\}/', '<?php endforeach; ?>', $php);
}

/**
 * Le fichier PHP à exécuter pour la vue $vue.
 * S'il existe un modèle app/vues/$vue.html.tpl, on le compile dans var/cache/ (seulement s'il a changé).
 * Sinon, c'est la vue PHP habituelle, app/vues/$vue.php.
 */
// Fourni.
function chemin_vue(string $vue): string
{
    $modele = DOSSIER_VUES . "/$vue.html.tpl";
    if (!is_file($modele)) {
        return DOSSIER_VUES . "/$vue.php";
    }
    $cache = DOSSIER_CACHE . "/$vue.php";
    if (!is_file($cache) || filemtime($cache) < filemtime($modele)) {
        if (!is_dir(DOSSIER_CACHE)) {
            mkdir(DOSSIER_CACHE, 0777, true);
        }
        file_put_contents($cache, compiler(file_get_contents($modele)));
    }
    return $cache;
}
