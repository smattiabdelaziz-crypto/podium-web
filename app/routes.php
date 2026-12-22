<?php
// La table des routes : quelle adresse appelle quel contrôleur (le nom de sa fonction).

return [
    ['GET', '/', 'accueil'],
    ['GET', '/equipes', 'classement'],
    // À FAIRE · étape 5 : la fiche d'une équipe, /equipes/{id}
    // À FAIRE · étape 6 : le formulaire, en GET et en POST sur /inscription
];
