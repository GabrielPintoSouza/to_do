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

function get(PDO $db) {
    //sql
    $query = 'SELECT title, description, complete_date FROM tasks';
    $tasks = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

    $_SESSION['tasks'] = $tasks;
}

function update() {}

function delete() {}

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
    if(session_status() === PHP_SESSION_NONE)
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
