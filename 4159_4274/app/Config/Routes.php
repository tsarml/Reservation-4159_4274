<?php
use CodeIgniter\Router\RouteCollection;

$routes->get('/', 'AuthController::loginForm');
$routes->get('/login', 'AuthController::loginForm');
$routes->post('/login', 'AuthController::login');
$routes->get('/register', 'AuthController::registerForm');
$routes->post('/register', 'AuthController::register');
$routes->get('/logout', 'AuthController::logout');

$routes->group('client', ['filter' => 'auth'], function($routes) {
    $routes->get('creneaux', 'ClientController::creneaux');
    $routes->get('reserver/(:num)', 'ClientController::reserver/$1');
    $routes->get('mes-reservations', 'ClientController::mesReservations');
    $routes->get('annuler/(:num)', 'ClientController::annuler/$1');
    $routes->get('profil', 'ClientController::profil');
    $routes->post('profil/update', 'ClientController::updateProfil');
});

$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');
    $routes->get('reservations', 'AdminController::reservations');
    $routes->post('reservation/statut/(:num)', 'AdminController::changerStatut/$1');
    $routes->get('creneaux', 'AdminController::creneaux');
    $routes->get('creneaux/nouveau', 'AdminController::creneauForm');
    $routes->post('creneaux/creer', 'AdminController::creerCreneau');
    $routes->get('creneaux/supprimer/(:num)', 'AdminController::supprimerCreneau/$1');
    $routes->get('ressources', 'AdminController::ressources');
    $routes->get('ressources/nouveau', 'AdminController::ressourceForm');
    $routes->post('ressources/creer', 'AdminController::creerRessource');
    $routes->get('ressources/supprimer/(:num)', 'AdminController::supprimerRessource/$1');
    $routes->get('clients', 'AdminController::clients');
});
