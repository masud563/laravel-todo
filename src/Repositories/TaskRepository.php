<?php
namespace App\Repositories;

use App\Models\Task;
use Exception;

class TaskRepository{

  private array $tasks = [];
  private string $filePath ;

  private function load(){
    if(!file_exists($this->filePath)){
      throw new Exception("File does not exists");
    }

    if(!is_readable($this->filePath)){
      throw new Exception("File is not readable");
    }
    $json = file_get_contents($this->filePath);
    $this->tasks = json_decode($json, true)??[];
  }

  private function save(){

    if(!file_exists($this->filePath)){
      touch('tasks.json');
    }

    if(!is_writable($this->filePath)){
      throw new Exception("File is not writeable");
    }
    $encodedJson = json_encode($this->tasks);
    file_put_contents($this->filePath, $encodedJson); 
  }
  public function __construct(string $filePath){
    $this->filePath = $filePath;
    $this->load();
  }

  public function all(): array{
    return array_map(
      fn($task) => new Task($task['id'],$task['title'],$task['done']),
      $this->tasks);
  }

  public function add(string $title ){
    $ids = array_column($this->tasks, 'id');
    $newId = $ids? max($ids) + 1: 1;
    $newTaskObj = new Task($newId, $title);
    
    array_push($this->tasks, $newTaskObj->toArray());
    $this->save();
  }

  public function toggle(int $id){
    foreach($this->tasks as &$task){
      if($task['id'] === $id){
        $task['done'] = !$task['done'];
        break;
      }
    }
    unset($task);
    $this->save();
  }

  public function delete(int $id){
    $this->tasks = array_values(array_filter($this->tasks, function($task) use($id){ return $task['id'] !== $id;}));
    $this->save();
  } 
}
