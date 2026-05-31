<?php

namespace todo\repository;

use PDO;
use todo\model\Task;

class TaskRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Returns a array with all tasks saved in database application
     */
    public function getAll(): array
    {
        $query = 'SELECT id, title, description, complete_date, status FROM tasks';
        $tasks = $this->pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);

        return $tasks;
    }

    /**
     * Insert a new task in database application
     */
    public function create(Task $task): int|false
    {
        $query = 'INSERT INTO tasks(title, description, complete_date) VALUES (:title, :description, :complete_date)';

        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(':title', $task->getTitle(), PDO::PARAM_STR);
        $stmt->bindValue(':description', $task->getDescription(), PDO::PARAM_STR);
        $stmt->bindValue(':complete_date', $task->getDate()->format('Y-m-d'), PDO::PARAM_STR);

        if (!$stmt->execute())
            return false;

        return $this->pdo->lastInsertId('tasks');
    }

    /**
     * Removes a task for database application
     */
    public function delete(int $id): bool
    {
        $query = 'DELETE FROM tasks WHERE id=:id';

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if (!$stmt->execute())
            return false;

        if ($stmt->rowCount() < 1)
            return false;

        return true;
    }

    public function update(Task $task): bool
    {
        $query = 'UPDATE tasks SET title=:title, description=:description, complete_date=:complete_date WHERE id=:id';

        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(':title', $task->getTitle(), PDO::PARAM_STR);
        $stmt->bindValue(':description', $task->getDescription(), PDO::PARAM_STR);
        $stmt->bindValue(':complete_date', $task->getDate()->format('Y-m-d'), PDO::PARAM_STR);
        $stmt->bindValue(':id', $task->getId(), PDO::PARAM_INT);

        if (!$stmt->execute())
            return false;

        if ($stmt->rowCount() < 1)
            return false;

        return true;
    }

    /**
     * Mark a task as check
     */
    public function check(int $id): bool
    {
        $query = 'UPDATE tasks SET status=1 WHERE id=:id';

        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if (!$stmt->execute())
            return false;

        if ($stmt->rowCount() < 1)
            return false;

        return true;
    }
}
