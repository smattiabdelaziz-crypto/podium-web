<?php
// La table des routes : quelle adresse appelle quel contrôleur (le nom de sa fonction).

return [
    ['GET', '/', 'accueil'],
    ['GET', '/equipes', 'classement'],
    ['GET', '/equipes/{id}', 'fiche_equipe'],
    ['GET', '/inscription', 'formulaire_inscription'],
    ['POST', '/inscription', 'inscrire'],
];
