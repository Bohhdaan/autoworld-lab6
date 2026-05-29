<?php

session_start();

$page = 'main';

$allowedPages = [
    'about',
    'registration',
    'registration_success',
    'login',
    'logout'
];

if (
    isset($_GET['action']) &&
    in_array($_GET['action'], $allowedPages)
) {
    $page = $_GET['action'];
}

?>

<?php include 'layout/header.php'; ?>

<div class="container">

    <?php include 'layout/left_menu.php'; ?>

    <main class="content">
        <?php include "views/$page.php"; ?>
    </main>

    <?php include 'layout/right_menu.php'; ?>

</div>

<?php include 'layout/footer.php'; ?>