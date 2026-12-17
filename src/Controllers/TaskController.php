<?php
  namespace App\Controllers;
use App\Repositories\TaskRepository;

class TaskController{

  public function __construct(TaskRepository $tasks){
    
  }
  public function index(){
    require __DIR__."./../Views/tasks.php";
  }

  public function store(){
    echo '/tasks';
  }

  public function toggle(){

  }

  public function destroy(){

  }
} 
