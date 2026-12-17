<?php  
namespace App\Views;
use App\Repositories\TaskRepository;

$tasks = new TaskRepository(__DIR__."./../../storage/tasks.json");
?>
<html>

<form action="/tasks" method="post">
  <input>

</form>
</html>
