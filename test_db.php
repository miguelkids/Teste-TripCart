<?php
try {
    $dsn = "mysql:host=127.0.0.1;port=3306;dbname=laravel_users";
    $user = "root";
    $pass = "";
    $pdo = new PDO($dsn, $user, $pass);
    echo "PDO MySQL is working and connected!\n";
}
catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Loaded extensions: " . implode(", ", get_loaded_extensions()) . "\n";
}
