<?php

if (!isset($_SESSION['user_id'])) {
    echo '<h2>Доступ заборонено</h2>';
    exit;
}

require_once __DIR__ . '/../config/database.php';

$errors = [];

$brand = '';
$model = '';
$year = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Марка

    if ($brand === '') {
        $errors[] = 'Введіть марку автомобіля';
    }

    // Модель

    if ($model === '') {
        $errors[] = 'Введіть модель автомобіля';
    }

    // Рік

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

    // Опис

    if ($description === '') {
        $errors[] = 'Введіть опис автомобіля';
    }

    // Якщо помилок немає

    if (empty($errors)) {

        $authorId = $_SESSION['user_id'];

        $visible = ($_SESSION['admin'] == 1) ? 1 : 0;

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO automobiles
            (brand, model, year, description, visible, author_id)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssisii",
            $brand,
            $model,
            $year,
            $description,
            $visible,
            $authorId
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        echo '<h2>Автомобіль успішно додано!</h2>';

        if ($visible == 0) {
            echo '<p>Запис очікує підтвердження адміністратора.</p>';
        }

        exit;
    }
}

?>

<h1>Додати автомобіль</h1>

<?php if (!empty($errors)): ?>

```
<div class="errors">

    <ul>

        <?php foreach ($errors as $error): ?>

            <li><?php echo $error; ?></li>

        <?php endforeach; ?>

    </ul>

</div>
```

<?php endif; ?>

<form action="" method="POST">

```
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

<button type="submit">
    Додати автомобіль
</button>

</form>
