<?php

$host = 'localhost';
$db = 'meals_db';
$user = 'root';
$pass = "";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $db = new PDO($dsn, $user, $pass);
} catch (PDOException $e) {
    die("Database connection failed");
}




?>