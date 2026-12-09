<?php 
require __DIR__."/vendor/autoload.php";
use App\Repositories\TaskRepository;
$repo = new TaskRepository(__DIR__."/storage/tasks.json");
$repo->add("Learn Laravel");
var_dump($repo->all());
