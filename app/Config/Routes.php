<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

/* Authentification */
$routes->get('/', 'AuthController::login');
$routes->post('login/connexion', 'AuthController::attemptLogin');
$routes->get('signup', 'AuthController::signup');
$routes->post('signup/newUser', 'AuthController::newUser');
$routes->get('logout', 'AuthController::logout');


/* Administrateur */
$routes->get('admin', 'AdminController::home');
/* Admin Utilisateur */
$routes->get('admin/listUser', 'AdminController::listUser');
$routes->get('admin/addUser', 'AdminController::addUser');
$routes->post('admin/newUser', 'AdminController::newUser');
$routes->get('admin/showUser/(:num)', 'AdminController::showUser/$1');
$routes->get('admin/getUser/(:num)', 'AdminController::getUser/$1');
$routes->post('admin/updateUser/(:num)', 'AdminController::updateUser/$1');
$routes->get('admin/deleteUser/(:num)', 'AdminController::deleteUser/$1');
/* Admin Naissance */
$routes->get('admin/listBorn', 'AdminController::listBorn');
$routes->get('admin/addBorn', 'AdminController::addBorn');
$routes->post('admin/newBorn', 'AdminController::newBorn');
$routes->get('admin/showBorn/(:num)', 'AdminController::showBorn/$1');
$routes->get('admin/getBorn/(:num)', 'AdminController::getBorn/$1');
$routes->post('admin/updateBorn/(:num)', 'AdminController::updateBorn/$1');
$routes->get('admin/deleteBorn/(:num)', 'AdminController::deleteBorn/$1');
/* Admin Declaration */
$routes->get('admin/listDeclaration', 'AdminController::listDeclaration');
$routes->get('admin/listDeclaration', 'AdminController::listDeclaration');
$routes->get('admin/addDeclaration', 'AdminController::addDeclaration');
$routes->post('admin/newDeclaration', 'AdminController::newDeclaration');
$routes->get('admin/showDeclaration/(:num)', 'AdminController::showDeclaration/$1');
$routes->get('admin/getDeclaration/(:num)', 'AdminController::getDeclaration/$1');
$routes->post('admin/updateDeclaration/(:num)', 'AdminController::updateDeclaration/$1');
$routes->get('admin/deleteDeclaration/(:num)', 'AdminController::deleteDeclaration/$1');


/* Agent de saisie */
$routes->get('agent', 'AgentController::home');
/* agent/naissance */
$routes->get('agent/listBorn', 'AgentController::listBorn');
$routes->get('agent/addBorn', 'AgentController::addBorn');
$routes->post('agent/newBorn', 'AgentController::newBorn');
$routes->get('agent/showBorn/(:num)', 'AgentController::showBorn/$1');
$routes->get('agent/getBorn/(:num)', 'AgentController::getBorn/$1');
$routes->post('agent/updateBorn/(:num)', 'AgentController::updateBorn/$1');
$routes->get('agent/deleteBorn/(:num)', 'AgentController::deleteBorn/$1');
/* agent declaration */
$routes->get('agent/listDeclaration', 'AgentController::listDeclaration');
$routes->get('agent/addDeclaration', 'AgentController::addDeclaration');
$routes->post('agent/newDeclaration', 'AgentController::newDeclaration');
$routes->get('agent/showDeclaration/(:num)', 'AgentController::showDeclaration/$1');
$routes->get('agent/getDeclaration/(:num)', 'AgentController::getDeclaration/$1');
$routes->post('agent/updateDeclaration/(:num)', 'AgentController::updateDeclaration/$1');
$routes->get('agent/deleteDeclaration/(:num)', 'AgentController::deleteDeclaration/$1');