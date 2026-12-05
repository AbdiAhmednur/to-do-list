<?php

try {

    $host = "localhost";
    $dbname = "to do list";
    $user = "root";
    $password = "";

    // Connect to the MySQL database using PDO
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $user,
        $password
    );

    // Enable error reporting
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    error_log($e->getMessage());
    http_response_code(500);
    exit('Database connection failed.');

}
