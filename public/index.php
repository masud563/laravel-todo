<?php 
require __DIR__.'/../vendor/autoload.php';

use App\Router;
use App\Controllers\TaskController;
use App\Repositories\TaskRepository;

$controller = new TaskController(new TaskRepository(__DIR__.'/../storage/tasks.json'));

$router = new Router();

$router->get('/', [$controller, 'index']);
$router->post('/tasks', [$controller, 'store']);
$router-> post('/tasks/toggle', [$controller, 'toggle']);
$router-> post('/tasks/delete', [$controller,'destroy']);

$router-> dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
