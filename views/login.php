<?php

require_once __DIR__ . '/../config/database.php';

$error = '';

$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, login, password, admin
         FROM users
         WHERE login = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $login
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (
        !$user ||
        !password_verify(
            $password,
            $user['password']
        )
    ) {

        $error = 'Невірний логін або пароль';

    } else {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['admin'] = $user['admin'];

        header('Location: index.php');
        exit;
    }
}

?>

<h1>Авторизація користувача</h1>

<?php if ($error): ?>

    <div class="errors">
        <?php echo $error; ?>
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

    <button type="submit">
        Увійти
    </button>

</form>