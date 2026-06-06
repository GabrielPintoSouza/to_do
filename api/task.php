<?php
//Deprecated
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
        $query = 'SELECT id, title, description, complete_date, status FROM tasks';
        $tasks = $db->query($query)->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($tasks);
        exit();
    } else {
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

//refactor
function update(PDO $db, ?array $json = null)
{
    if (isset($json)) {
        $id = $json['id'] ?? null;
        $status = $json['status'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID não informado']);
            exit;
        }

        if (!$status || ($status != 1 && $status != 0)) {
            http_response_code(400);
            echo json_encode(['error' => 'Status não informado']);
            exit;
        }

        //sql
        $query = 'UPDATE tasks SET status=:status WHERE id=:id';
        $stmt = $db->prepare($query);

        $stmt->bindValue(':status', $status, PDO::PARAM_BOOL);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->execute();

        echo json_encode(['success' => true]);
        exit();
    } else {
        //filter params
        $id = filter_input(INPUT_POST, 'edit-id', FILTER_SANITIZE_NUMBER_INT);
        $title = filter_input(INPUT_POST, 'edit-title', FILTER_SANITIZE_SPECIAL_CHARS);
        $description = filter_input(INPUT_POST, 'edit-description', FILTER_SANITIZE_SPECIAL_CHARS);
        $date = filter_input(INPUT_POST, 'edit-date', FILTER_UNSAFE_RAW);

        //sql
        $query = 'UPDATE tasks SET title=:title, description=:description, complete_date=:date WHERE id=:id';
        $stmt = $db->prepare($query);

        $stmt->bindValue(':title', $title, PDO::PARAM_STR);
        $stmt->bindValue(':description', $description, PDO::PARAM_STR);
        $stmt->bindValue(':date', $date, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->execute();
    }
}

function delete(PDO $db, array $json)
{
    $id = $json['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID não informado']);
        exit;
    }

    $stmt = $db->prepare('DELETE FROM tasks WHERE id = :id');
    $stmt->execute([':id' => $id]);

    echo json_encode(['success' => true]);
    exit();
}

function invalidRequest()
{
    header('HTTP/1.1 405 Method Not Allowed');
    echo 'Method invalid.';
    exit();
}

$rawInput = file_get_contents('php://input');
$json = json_decode($rawInput, true) ?? [];

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    if (isset($_POST['_method']))
        $method = strtoupper($_POST['_method']);

    if (isset($json['_method']))
        $method = strtoupper($json['_method']);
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

    $fn = $methodMap[$method];
    $method === 'DELETE' || ('PUT' && isset($json) && !empty($json)) ? $fn($db, $json) : $fn($db);

    header('Location: ../app/index.php');
} catch (Exception $e) {
    error_log("[ERR_APPLICATION]: File {$e->getFile()} on line {$e->getLine()} | {$e->getMessage()}");
    echo 'Oops! A problem occurred during execution. <br>';
    echo '<a href="../app/index.php">Back</a>';
}
