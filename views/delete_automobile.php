<?php

if (
    !isset($_SESSION['admin']) ||
    $_SESSION['admin'] != 1
) {

    echo "<h2>Доступ заборонено</h2>";
    exit;
}

require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM automobiles WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$car = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$car) {

    echo "<h2>Такої сторінки не існує</h2>";
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM automobiles WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

?>

<h2>Автомобіль успішно видалено</h2>

<p>
    <a href="index.php?action=automobiles">
        Повернутися до списку автомобілів
    </a>
</p>
