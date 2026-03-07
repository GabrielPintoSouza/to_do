<?php
namespace todo\controller;

use Exception;
use PDO;
use todo\repository\TaskRepository;

class TaskController{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(){
        $taskRepository = new TaskRepository($this->pdo);
        return $taskRepository->getAll();
    }

}