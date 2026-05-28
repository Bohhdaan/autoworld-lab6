<?php

$host = 'localhost';
$user = 'root';
$password = 'root';
$database = 'autoworld';
$port = 8889;

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database,
    $port
);

if (!$conn) {
    die('Помилка підключення до бази даних: ' . mysqli_connect_error());
}