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
    // À FAIRE · étape 7
    //   'nom'          → '$nom'
    //   'equipe.nom'   → "$equipe['nom']"
    //   Indice : explode('.', $texte), le premier morceau devient la variable, les autres des clés.
    //   Une expression qui contient autre chose que des lettres et des points : InvalidArgumentException.
    a_faire('expression() dans bouchon/templates.php : étape 7');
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
    /* À FAIRE · étape 7. Chaque règle est un remplacement, avec preg_replace ou preg_replace_callback.
         1. {# ... #}          → rien
         2. {{ x }}            → '<?= e(' . expression('x') . ') ?>'
            {{ x|raw }}        → '<?= ' . expression('x') . ' ?>'
         3. {% for x in l %}   → '<?php foreach ($l as $x): ?>'     (et {% for k, v in l %})
         4. {% if x %}, {% else %}, {% endif %}, {% endfor %}
       Exemple pour la règle 2 :
         $php = preg_replace_callback('/\{\{\s*(.+?)\s*\}\}/', fn($m) => '<?= e(' . expression($m[1]) . ') ?>', $php);
    */
    a_faire('compiler() dans bouchon/templates.php : étape 7');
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
