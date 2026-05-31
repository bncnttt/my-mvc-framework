<?php
use App\Controllers\TaskController;

$router->get('/',                         [TaskController::class, 'index']);
$router->get('/tasks',                    [TaskController::class, 'index']);
$router->get('/projects/create',          [TaskController::class, 'createProject']);
$router->post('/projects',                [TaskController::class, 'storeProject']);
$router->post('/projects/{id}/delete',    [TaskController::class, 'destroyProject']);
$router->get('/tasks/create',             [TaskController::class, 'createTask']);
$router->post('/tasks',                   [TaskController::class, 'storeTask']);
$router->get('/tasks/{id}/edit',          [TaskController::class, 'editTask']);
$router->post('/tasks/{id}/update',       [TaskController::class, 'updateTask']);
$router->post('/tasks/{id}/delete',       [TaskController::class, 'destroyTask']);
