<?php 
namespace App\Models;

class Task{
  private int $id;
  private string $title;
  private bool $done;
  public function __construct(
    public readonly int $id,
    public string $title,
    public bool $done = false
  ){
    $this->id = $id;
    $this->title = $title;
    $this->done = $done;
  }
  public function toArray(){
    return ["id"=> $this->id, "title" => $this->title, "done" => $this->done];
  }
}


