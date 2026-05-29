<?php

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

if (
    $car['visible'] == 0 &&
    (
        !isset($_SESSION['admin']) ||
        $_SESSION['admin'] != 1
    )
) {

    echo "<h2>Такої сторінки не існує</h2>";
    exit;
}

?>

<h1>Перегляд автомобіля</h1>

<div class="car-card">

<h2>
    <?php echo htmlspecialchars($car['brand']); ?>
    <?php echo htmlspecialchars($car['model']); ?>
</h2>

<p>
    <strong>Рік випуску:</strong>
    <?php echo $car['year']; ?>
</p>

<p>
    <strong>Опис:</strong>
</p>

<p>
    <?php echo nl2br(
        htmlspecialchars($car['description'])
    ); ?>
</p>

<p>
    <strong>Дата додавання:</strong>
    <?php echo $car['date']; ?>
</p>

</div>

<p>

<a href="index.php?action=automobiles">
    Повернутися до списку автомобілів
</a>

</p>
