<?php

namespace todo\repository;

use PDO;

class TaskRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $query = 'SELECT id, title, description, complete_date, status FROM tasks';
        $tasks = $this->pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);

        return $tasks;
    }
}
