<?php 
require __DIR__."/vendor/autoload.php";
use App\Repositories\TaskRepository;
$repo = new TaskRepository(__DIR__."/storage/tasks.json");
$repo->delete(count($repo->all()));
var_dump($repo->all());
