<?php 
namespace App\Models;
use App\Repositories\TaskRepository;
class Task{
  public function __construct(
    public int $id,
    public string $title,
    public bool $done = false
  ){
//    $repo = new TaskRepository(__DIR__."../../storage/tasks.json");
    $this->id = $id;
    $this->title = $title;
    $this->done = $done;
  }
  public function toArray(){
    return ["id"=> $this->id, "title" => $this->title, "done" => $this->done];
  }
}


