<?php
namespace todo\controller;

use Exception;
use PDO;
use todo\repository\TaskRepository;
use todo\model\Task;

class TaskController{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll():array{
        $taskRepository = new TaskRepository($this->pdo);
        return $taskRepository->getAll();
    }

    public function create(array $data):int|false{
        $taskRepository = new TaskRepository($this->pdo);

        $task = new Task($data['title'], $data['date'], $data['description']);

        return $taskRepository->create($task);
    }

    public function delete(array $data):bool{
        $taskRepository = new TaskRepository($this->pdo);

        return $taskRepository->delete($data['id']);
    }

    public function update(array $data):bool{
        $taskRepository = new TaskRepository($this->pdo);

        $task = new Task($data['title'], $data['date'], $data['description'], $data['id']);

        return $taskRepository->update($task);
    }

    public function check(array $data):bool{
        $taskRepository = new TaskRepository($this->pdo);

        return $taskRepository->check($data['id']);
    }
}