<?php
date_default_timezone_set('America/Sao_Paulo');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <table></table>
        </div>
    </main>

    <footer>
        Made by GabrielPS &copy;2026
    </footer>
</body>

</html>