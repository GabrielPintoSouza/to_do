<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

date_default_timezone_set('America/Sao_Paulo');

if (!isset($_SESSION['task'])) {
    header("Location: ./task.php?id={$_GET['id']}");
    exit();
}

$task = $_SESSION['task'];
unset($_SESSION['task']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>Edit Task</title>
</head>

<body>
    <header>
        <h1>To do List</h1>
    </header>

    <main>
        <div id="edit-container">
            <h2>Edit your task</h2>
            <form action="task.php" method="post">
                <label for="title">Task title</label>
                <input type="text" name="title" id="title" placeholder="Insert task title..." required value="<?= htmlspecialchars($task['title']) ?>">

                <label for="date">Completion date</label>
                <input type="date" name="date" id="date" required value="<?= htmlspecialchars(date('Y-m-d', strtotime($task['complete_date']))) ?>">

                <label for="description">Description</label>
                <textarea name="description" id="description"><?= htmlspecialchars($task['title']) ?></textarea>

                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="task-id" value="<?= htmlspecialchars($task['id']) ?>">
                <input type="submit" value="Edit">
            </form>
        </div>

        <a href="./index.php">Back to task list</a>

    </main>

    <footer>
        Made by GabrielPS &copy;2026
    </footer>

    <script src="./node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>