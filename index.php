<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

date_default_timezone_set('America/Sao_Paulo');

$tasks = [];

if (!isset($_SESSION['tasks'])) {
    header('Location: ./task.php');
    exit();
} else {
    $tasks = $_SESSION['tasks'];
    unset($_SESSION['tasks']);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./node_modules/bootstrap/dist/css/bootstrap.min.css">
    <title>To do</title>
</head>

<body>
    <header>
        <h1>To do List</h1>
    </header>

    <main>
        <div id="register-container">
            <h2>New task</h2>
            <form action="task.php" method="post">
                <label for="title">Task title</label>
                <input type="text" name="title" id="title" placeholder="Insert task title..." required>

                <label for="date">Completion date</label>
                <input type="date" name="date" id="date" required value="<?= date('Y-m-d') ?>">

                <label for="description">Description</label>
                <textarea name="description" id="description"></textarea>

                <input type="submit" value="Create">
            </form>
        </div>

        <div id="list-container">
            <h2>Tasks</h2>
            <?php
            if (empty($tasks)):
            ?>
                <p>Any task found.</p>
            <?php
            else:
            ?>
                <table>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Completion deadline</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($tasks as $key => $value):
                    ?>
                        <tr>
                            <td><?= $key + 1 ?></td>
                            <td><?= htmlspecialchars($value['title']) ?></td>
                            <td><?= htmlspecialchars($value['description']) ?></td>
                            <td><?= htmlspecialchars($value['complete_date']) ?></td>
                            <td>
                                <form action="./task.php" method="post" style="display: inline-block;">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="task-id" value="<?= htmlspecialchars($value['id']) ?>">
                                    <input type="submit" value="Delete">
                                </form>

                                <a href="./edit_task.php?id=<?= htmlspecialchars($value['id']) ?>">Edit</a>
                            </td>
                        </tr>
                    <?php
                    endforeach;
                    ?>
                </table>
            <?php
            endif;
            ?>
            <table></table>
        </div>
    </main>

    <footer>
        Made by GabrielPS &copy;2026
    </footer>

    <script src="./node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>