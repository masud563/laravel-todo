<?php
namespace App\Repositories;

use App\Models\Task;
class TaskRepository{

  private array $tasks = [];
  private string $filePath ;

  private function load(){
    $json = file_get_contents($this->filePath);
    $this->tasks = json_decode($json, true);
  }

  private function save(){
    $encodedJson = json_encode($this->tasks);
    file_put_contents($this->filePath, $encodedJson); 
  }
  public function __construct(string $filePath){
    $this->filePath = $filePath;
    $this->load();
  }

  public function all(){
    return $this->tasks;
  }

  public function add(string $title ){
    $newTaskObj = new Task(count($this->tasks), $title);
    
    array_push($this->tasks, $newTaskObj->toArray());
  }

  public function toggle(int $id){
    foreach($this->tasks as &$task){
      if($task['id'] === $id){
        $task['done'] = !$task['done'];
        break;
      }
    }
    unset($user);
  }

  public function delete(int $id){
    $this->tasks = array_filter($this->tasks, function($task) use($id){ $task->id !== $id;});
  } 
}
