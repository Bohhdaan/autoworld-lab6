<?php

require_once __DIR__ . '/../config/database.php';

$errors = [];

$login = '';
$password = '';
$repeatPassword = '';
$email = '';
$website = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $repeatPassword = trim($_POST['repeat_password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $website = trim($_POST['website'] ?? '');

    // ЛОГІН
    // мінімум 4 символи
    // латиниця, кирилиця, цифри, _, -

    if (!preg_match('/^[a-zA-Zа-яА-ЯіїєІЇЄ0-9_-]{4,}$/u', $login)) {
        $errors[] = 'Логін введений некоректно';
    }

    // ПАРОЛЬ
    // мінімум 7 символів
    // великі, малі літери та цифри

    if (
        !preg_match(
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{7,}$/',
            $password
        )
    ) {
        $errors[] = 'Пароль має містити великі, малі літери та цифри';
    }

    // ПОВТОР ПАРОЛЯ

    if ($password !== $repeatPassword) {
        $errors[] = 'Паролі не співпадають';
    }

    // EMAIL

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email введений некоректно';
    }

    // ВАРІАНТ 10 — МОЯ ВЕБ-СТОРІНКА
    // поле може бути порожнім
    // максимум 255 символів
    // якщо заповнене — перевірка URL

    if ($website !== '') {

        if (mb_strlen($website) > 255) {
            $errors[] = 'Веб-сторінка не повинна перевищувати 255 символів';
        }

        $websitePattern = '/^(https?:\/\/)([a-zA-Z0-9_-]+\.)+[a-zA-Z]{2,}(\/[^\s]*)?(\?[^\s]*)?$/';

        if (!preg_match($websitePattern, $website)) {
            $errors[] = 'Посилання на веб-сторінку введене некоректно';
        }
    }

    // ЯКЩО ПОМИЛОК НЕМАЄ

    if (empty($errors)) {

    $hashedPassword = password_hash(
        $password,
        PASSWORD_BCRYPT
    );

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (login, password, email, website)
         VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $login,
        $hashedPassword,
        $email,
        $website
    );

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    header('Location: index.php?action=registration_success');
    exit;
}
}

?>

<h1>Реєстрація користувача</h1>

<?php if (!empty($errors)): ?>

    <div class="errors">

        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>

    </div>

<?php endif; ?>

<form action="" method="POST" class="registration-form">

    <div class="form-group">

        <label for="login">
            Логін
        </label>

        <input
            type="text"
            id="login"
            name="login"
            value="<?php echo htmlspecialchars($login); ?>"
        >

    </div>

    <div class="form-group">

        <label for="password">
            Пароль
        </label>

        <input
            type="password"
            id="password"
            name="password"
        >

    </div>

    <div class="form-group">

        <label for="repeat_password">
            Повторіть пароль
        </label>

        <input
            type="password"
            id="repeat_password"
            name="repeat_password"
        >

    </div>

    <div class="form-group">

        <label for="email">
            Електронна пошта
        </label>

        <input
            type="text"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($email); ?>"
        >

    </div>

    <div class="form-group">

        <label for="website">
            Моя веб-сторінка
        </label>

        <input
            type="text"
            id="website"
            name="website"
            value="<?php echo htmlspecialchars($website); ?>"
        >

    </div>

    <button type="submit">
        Зареєструватися
    </button>

</form>