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
    <link rel="stylesheet" href="./node_modules/bootstrap-icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="index.css">
    <title>To do</title>
</head>

<body class="container todo-background-primary mt-3 mb-3 rounded-5">
    <header>
        <h1 class="text-primary text-center">To do List <i class="bi bi-list-check"></i></h1>
    </header>

    <main>
        <div id="register-container">
            <!-- Modal -->
            <div class="modal fade" id="register-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header todo-background-primary">
                            <h1 class="modal-title fs-3" id="exampleModalLabel">New Task</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="task.php" method="post">
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label for="title" class="form-label">Task title</label>
                                        <input type="text" class="form-control" name="title" id="title" placeholder="Insert task title..." required>
                                    </div>

                                    <div class="col">
                                        <label for="date" class="form-label">Completion date</label>
                                        <input type="date" class="form-control" name="date" id="date" required value="<?= date('Y-m-d') ?>">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control" id="description" rows="5"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="edit-container">
            <!-- Modal -->
            <div class="modal fade" id="edit-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header todo-background-primary">
                            <h1 class="modal-title fs-3" id="exampleModalLabel">Edit your task</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="task.php" method="post">
                            <input type="hidden" name="_method" value="PUT">
                            <input type="hidden" name="task-id">

                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label for="title" class="form-label">Task title</label>
                                        <input type="text" class="form-control" name="title" id="title" placeholder="Insert task title..." required>
                                    </div>

                                    <div class="col">
                                        <label for="date" class="form-label">Completion date</label>
                                        <input type="date" class="form-control" name="date" id="date" required value="<?= date('Y-m-d') ?>">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control" id="description" rows="5"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="list-container">
            <div class="row">
                <div class="col-1">
                    <h2>Tasks</h2>
                </div>

                <div class="col-2">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#register-modal">
                        Create <i class="bi bi-plus-lg"></i>
                    </button>
                </div>
            </div>

            <?php
            if (empty($tasks)):
            ?>
                <p>Any task found.</p>
            <?php
            else:
            ?>
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th class="col-4">Description</th>
                            <th>Completion deadline</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $key => $value):
                        ?>
                            <tr>
                                <td><?= $key + 1 ?></td>
                                <td><?= htmlspecialchars($value['title']) ?></td>
                                <td><?= htmlspecialchars($value['description']) ?></td>
                                <td class="text-center"><?= htmlspecialchars(date('Y-m-d', strtotime($value['complete_date']))) ?></td>
                                <td>
                                    <form action="./task.php" method="post" style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="task-id" value="<?= htmlspecialchars($value['id']) ?>">
                                        <button type="submit" class="btn btn-danger">Delete <i class="bi bi-trash"></i></button>
                                    </form>

                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#edit-modal">
                                        Edit <i class="bi bi-pen"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php
                        endforeach;
                        ?>
                    </tbody>
                </table>
            <?php
            endif;
            ?>
            <table></table>
        </div>
    </main>

    <footer>
        <div class="text-center">Made by GabrielPS &copy;2026</div>
    </footer>

    <script src="./node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>