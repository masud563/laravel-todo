<?php 
namespace App\Models;

class Task{
  public function __construct(
    public readonly int $id,
    public string $title,
    public bool $done = true
  ){

  }
  public function toArray(){
    return ["id"=> $this->id, "title" => $this->title, "done" => $this->done];
  }
}


?>
