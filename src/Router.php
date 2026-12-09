<?php
namespace App;


class Router{
  private array $routes;
  
  public function get($path, $func){
   $this->routes['GET'][$path] = $func;
  }

  public function post(string $path, callable $handler){
    $this->routes['POST'][$path]=$handler;
  }

  public function dispatch($method, $path){
    $handler = $this->routes[$method][$path] ?? null;

    if(!$handler){
      http_response_code(404);
      echo 'not found'; 
    return;
    }
    $handler();
  }

}
