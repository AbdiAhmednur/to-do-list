<?php

// Connect to the database
require_once "conn.php";

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {

    // Get the task entered by the user
    $task = trim($_POST["task"] ?? "");

    // Make sure the task is not empty
    if ($task !== "") {

        // Prepare the INSERT statement
        $insert = $conn->prepare(
            "INSERT INTO tasks (name) VALUES (:name)"
        );

        // Execute the statement
        $insert->execute([
            ":name" => $task
        ]);
    }

    // Return to the To-Do List page
    header("Location: index.php");
    exit;
}

// Redirect if someone opens insert.php directly
header("Location: index.php");
exit;
