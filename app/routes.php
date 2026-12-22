<?php
// La table des routes : quelle adresse appelle quel contrôleur (le nom de sa fonction).

return [
    ['GET', '/', 'accueil'],
    ['GET', '/equipes', 'classement'],
    ['GET', '/equipes/{id}', 'fiche_equipe'],
    // À FAIRE · étape 6 : le formulaire, en GET et en POST sur /inscription
];
