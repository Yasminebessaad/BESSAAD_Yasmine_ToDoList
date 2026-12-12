<?php

session_start();

// Génération du jeton CSRF s'il n'existe pas encore
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Chargement des dépendances
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/models/Task.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

// Instanciation du modèle et du contrôleur
$pdo = getDatabaseConnection();
$taskModel = new Task($pdo);
$controller = new TaskController($taskModel);

// Lecture de l'action demandée (par défaut : index)
$action = $_GET['action'] ?? 'index';

// Liste blanche des actions autorisées
$allowedActions = [
    'index'  => 'index',
    'add'    => 'add',
    'edit'   => 'edit',
    'update' => 'update',
    'toggle' => 'toggle',
    'delete' => 'delete',
];

if (array_key_exists($action, $allowedActions)) {
    $method = $allowedActions[$action];
    $controller->$method();
} else {
    $controller->render404("L'action demandée n'existe pas.");
}