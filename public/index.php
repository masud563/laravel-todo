<?php 
require __DIR__.'/../vendor/autoload.php';

use App\Router;
use App\Controller\TaskController;
use App\repositories\TaskRepository;

$controller = new TaskController(new TaskRepository(__DIR__.'/../storage/tasks.json'));

$router = new Router();

$router->get('/', [$controller, 'index']);
$router->get('/tasks', [$controller, 'store']);
$router-> get('/tasks/toggle', [$controller, 'toggle']);
$router-> get ('/tasks/delete', [$controller,'destroy']);

$router-> dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
?>
