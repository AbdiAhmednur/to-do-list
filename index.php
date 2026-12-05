

<?php

require_once "conn.php";

// Retrieve all tasks from the database
$data = $conn->query("SELECT * FROM tasks");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>My To-Do List</title>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">

        <!-- Task Form -->
        <form method="POST" action="insert.php"
              class="d-flex justify-content-center gap-3 mb-5">

            <input
                type="text"
                name="task"
                class="form-control"
                style="max-width: 350px;"
                placeholder="Enter task"
                required
            >

            <button type="submit" name="submit" class="btn btn-primary">
                Create
            </button>

        </form>

        <!-- Task Table -->
        <table class="table align-middle">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Task Name</th>
                    <th scope="col" class="text-end">Update</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($row = $data->fetch(PDO::FETCH_OBJ)): ?>

                    <tr>
                        <td>
                            <?php echo $row->id; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row->name); ?>
                        </td>

                        <td class="text-end">
                            <a class="btn btn-primary" href="update.php?update_id=<?= (int) $row->id ?>">Update</a>
                        </td>

                        <td class="text-end">
                            <form method="post" action="delete.php" class="d-inline">
                                <input type="hidden" name="delete_id" value="<?= (int) $row->id ?>">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
