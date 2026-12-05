<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if (is_int($id)) {
        require_once __DIR__ . '/conn.php';

        $delete = $conn->prepare('DELETE FROM tasks WHERE id = :id');
        $delete->execute(['id' => $id]);
    }
}

header('Location: index.php', true, 303);
exit;
