<?php

require_once __DIR__ . '/../config/database.php';

if (
    isset($_SESSION['admin']) &&
    $_SESSION['admin'] == 1
) {

    $sql = "
        SELECT *
        FROM automobiles
        ORDER BY date DESC
    ";

} else {

    $sql = "
        SELECT *
        FROM automobiles
        WHERE visible = 1
        ORDER BY date DESC
    ";
}

$result = mysqli_query($conn, $sql);

?>

<h1>Автомобілі</h1>

<?php if (mysqli_num_rows($result) === 0): ?>

<p>Автомобілі поки відсутні.</p>

<?php else: ?>

<?php while ($car = mysqli_fetch_assoc($result)): ?>

    <div class="car-card">

        <h2>
            <?php echo htmlspecialchars($car['brand']); ?>
            <?php echo htmlspecialchars($car['model']); ?>
        </h2>

        <p>
            <strong>Рік:</strong>
            <?php echo $car['year']; ?>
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

        <p>

            <a href="index.php?action=view_automobile&id=<?php echo $car['id']; ?>">
                Перегляд
            </a>

            <?php if (
                isset($_SESSION['admin']) &&
                $_SESSION['admin'] == 1
            ): ?>

                |
                <a href="index.php?action=update_automobile&id=<?php echo $car['id']; ?>">
                    Редагувати
                </a>

                |

                <a
                    href="index.php?action=delete_automobile&id=<?php echo $car['id']; ?>"
                    onclick="return confirm('Видалити автомобіль?')"
                >
                    Видалити
                </a>

            <?php endif; ?>

        </p>

    </div>

    <hr>

<?php endwhile; ?>

<?php endif; ?>
