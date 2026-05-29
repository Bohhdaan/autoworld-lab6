<div class="left-menu">

<ul>

    <li>
        <a href="index.php">
            Головна
        </a>
    </li>

    <li>
        <a href="index.php?action=about">
            Про сайт
        </a>
    </li>

    <li>
        <a href="index.php?action=automobiles">
            Автомобілі
        </a>
    </li>

    <li>
        <a href="index.php?action=registration">
            Реєстрація
        </a>
    </li>

    <?php if (!isset($_SESSION['user_id'])): ?>

        <li>
            <a href="index.php?action=login">
                Увійти
            </a>
        </li>

    <?php else: ?>

        <li>
            <a href="index.php?action=create_automobile">
                Додати автомобіль
            </a>
        </li>

        <li>
            <a href="index.php?action=logout">
                Вийти
            </a>
        </li>

    <?php endif; ?>

</ul>

</div>
