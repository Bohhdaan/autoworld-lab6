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

$errors = [];

$brand = $car['brand'];
$model = $car['model'];
$year = $car['year'];
$description = $car['description'];
$visible = $car['visible'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $visible = isset($_POST['visible']) ? 1 : 0;

    if ($brand === '') {
        $errors[] = 'Введіть марку автомобіля';
    }

    if ($model === '') {
        $errors[] = 'Введіть модель автомобіля';
    }

    if (
        !filter_var(
            $year,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1900,
                    'max_range' => date('Y')
                ]
            ]
        )
    ) {
        $errors[] = 'Введіть коректний рік випуску';
    }

    if ($description === '') {
        $errors[] = 'Введіть опис автомобіля';
    }

    if (empty($errors)) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE automobiles
            SET
                brand = ?,
                model = ?,
                year = ?,
                description = ?,
                visible = ?
            WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssisii",
            $brand,
            $model,
            $year,
            $description,
            $visible,
            $id
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        echo "<h2>Автомобіль успішно оновлено</h2>";

        echo '<p><a href="index.php?action=automobiles">Повернутися до списку автомобілів</a></p>';

        exit;
    }
}

?>

<h1>Редагування автомобіля</h1>

<?php if (!empty($errors)): ?>

<div class="errors">

<ul>

    <?php foreach ($errors as $error): ?>

        <li><?php echo $error; ?></li>

    <?php endforeach; ?>

</ul>

</div>

<?php endif; ?>

<form method="POST">

<div class="form-group">

    <label for="brand">
        Марка
    </label>

    <input
        type="text"
        id="brand"
        name="brand"
        value="<?php echo htmlspecialchars($brand); ?>"
    >

</div>

<div class="form-group">

    <label for="model">
        Модель
    </label>

    <input
        type="text"
        id="model"
        name="model"
        value="<?php echo htmlspecialchars($model); ?>"
    >

</div>

<div class="form-group">

    <label for="year">
        Рік випуску
    </label>

    <input
        type="number"
        id="year"
        name="year"
        value="<?php echo htmlspecialchars($year); ?>"
    >

</div>

<div class="form-group">

    <label for="description">
        Опис
    </label>

    <textarea
        id="description"
        name="description"
        rows="5"
    ><?php echo htmlspecialchars($description); ?></textarea>

</div>

<div class="form-group">

    <label>

        <input
            type="checkbox"
            name="visible"
            <?php echo $visible ? 'checked' : ''; ?>
        >

        Опубліковано

    </label>

</div>

<button type="submit">
    Зберегти зміни
</button>

</form>
