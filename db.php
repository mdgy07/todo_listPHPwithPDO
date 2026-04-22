<?php

$host = "localhost";
$dbname = "todo_db";
$user = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
} catch (PDOException $e) {
    die("Erreur DB : " . $e->getMessage());
}


?>