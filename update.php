<?php

$id = filter_input(INPUT_GET, 'update_id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if (!is_int($id)) {
    http_response_code(400);
    exit('Invalid task ID.');
}

require_once __DIR__ . '/conn.php';

$select = $conn->prepare('SELECT name FROM tasks WHERE id = :id');
$select->execute(['id' => $id]);
$row = $select->fetch(PDO::FETCH_OBJ);

if (!$row) {
    http_response_code(404);
    exit('Task not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedTask = $_POST['task'] ?? '';
    $task = is_string($submittedTask) ? trim($submittedTask) : '';

    if ($task === '') {
        http_response_code(422);
        $error = 'Enter a task name.';
    } else {
        $update = $conn->prepare('UPDATE tasks SET name = :name WHERE id = :id');
        $update->execute(['name' => $task, 'id' => $id]);

        header('Location: index.php', true, 303);
        exit;
    }
}

$pageTitle = 'Update task';
include __DIR__ . '/header.php';
?>
    <main class="container mt-5">
        <form method="post" action="update.php?update_id=<?= $id ?>">
            <label for="task" class="form-label">Task name</label>
            <input id="task" type="text" name="task" class="form-control mb-3"
                   value="<?= htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8') ?>" required>
            <?php if ($error !== ''): ?>
                <p class="text-danger"><?= $error ?></p>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="index.php" class="btn btn-link">Cancel</a>
        </form>
    </main>
<?php include "footer.php"; ?>
