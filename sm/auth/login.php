<?php
$title_page = "Login";
require_once __dir__ . '/../includes/header.php';
require_once __dir__ . '/../includes/center.php';
?>

<div class="page_auth">
    <button class="button_back" id="button_back"><&nbsp&nbsp<?= t($title_page) ?></button>
    <form class="container_login" action="/sm/assets/php/logic.php" method="POST">
        <h1 class="color_black">Login</h1>
        <input class="input_username_login" name="input_username_login" type="text" placeholder="Username" required>
        <input class="input_password_login" name="input_password_login" type="password" placeholder="Password" required>
        <button class="button_submit_login" name="button_submit_login" type="submit">Login</button>
        <a class="link_signup" href="/sm/auth/signup.php">Sign Up</a>
    </form>
</div>

<?php require_once __dir__ . '/../includes/footer.php'; ?>