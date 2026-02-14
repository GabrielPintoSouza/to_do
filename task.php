<?php
//behavior functions

function create(PDO $db)
{
    //filter params
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
    $date = filter_input(INPUT_POST, 'date', FILTER_UNSAFE_RAW);

    //sql
    $query = 'INSERT INTO tasks (title, description, complete_date) VALUES (:title, :description, :date)';
    $stmt = $db->prepare($query);

    $stmt->bindValue(':title', $title, PDO::PARAM_STR);
    $stmt->bindValue(':description', $description, PDO::PARAM_STR);
    $stmt->bindValue(':date', $date, PDO::PARAM_STR);

    $stmt->execute();
}

function get(PDO $db)
{
    if (!isset($_GET['id'])) {
        //list all
        $query = 'SELECT id, title, description, complete_date FROM tasks';
        $tasks = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

        $_SESSION['tasks'] = $tasks;
    }else{
        //list specific
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

        $query = 'SELECT id, title, description, complete_date FROM tasks WHERE id=:id';
        $stmt = $db->prepare($query);

        $stmt->bindValue(':id', $id);

        $stmt->execute();
        $task = $stmt->fetch(PDO::FETCH_ASSOC);

        $_SESSION['task'] = $task;
        header("Location: ./edit_task.php?id=$id");
        exit();
    }
}

function update(PDO $db) {
    //filter params
    $id = filter_input(INPUT_POST, 'task-id', FILTER_SANITIZE_NUMBER_INT);
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_SPECIAL_CHARS);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
    $date = filter_input(INPUT_POST, 'date', FILTER_UNSAFE_RAW);

    //sql
    $query = 'UPDATE tasks SET title=:title, description=:description, complete_date=:date WHERE id=:id';
    $stmt = $db->prepare($query);

    $stmt->bindValue(':title', $title, PDO::PARAM_STR);
    $stmt->bindValue(':description', $description, PDO::PARAM_STR);
    $stmt->bindValue(':date', $date, PDO::PARAM_STR);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    $stmt->execute();
}

function delete(PDO $db)
{
    //filter params
    $id = filter_input(INPUT_POST, 'task-id', FILTER_SANITIZE_NUMBER_INT);

    //sql
    $query = 'DELETE FROM tasks WHERE id=:id';
    $stmt = $db->prepare($query);

    $stmt->bindValue(':id', $id);

    $stmt->execute();
}

function invalidRequest()
{
    header('HTTP/1.1 405 Method Not Allowed');
    echo 'Method invalid.';
    exit();
}

//intercept request
if ($_POST['_method'] ?? null) {
    $method = strtoupper($_POST['_method']);
} else {
    $method = $_SERVER['REQUEST_METHOD'];
}

//allowed methods
$methodMap = [
    'POST' => 'create',
    'GET' => 'get',
    'PUT' => 'update',
    'DELETE' => 'delete'
];

if (!isset($methodMap[$method]))
    invalidRequest();

try {
    if (session_status() === PHP_SESSION_NONE)
        session_start();

    require_once './db/db_connection.php';
    $db = connection();

    $methodMap[$method]($db);
    header('Location: ./index.php');
} catch (Exception $e) {
    error_log("[ERR_APPLICATION]: File {$e->getFile()} on line {$e->getLine()} | {$e->getMessage()}");
    echo 'Oops! A problem occurred during execution. <br>';
    echo '<a href="./index.php">Back</a>';
}
