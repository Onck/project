<?php
$title_page = "Sign Up";
require_once __dir__ . '/../includes/header.php';
require_once __dir__ . '/../includes/center.php';
?>

<div class="page_auth">
    <button class="button_back" id="button_back"><&nbsp&nbsp<?= t($title_page) ?></button>
    <form class="container_signup" action="/sm/auth/login.php" method="post">
        <h1 class="color_black">Sign Up</h1>
        <input class="input_full_name_signup" name="input_full_name_signup" type="text" placeholder="Full Name" required>
        <input class="input_no_hp_wa_signup" name="input_no_hp_wa_signup" type="text" placeholder="No. HP/WA" required>
        <input class="input_username_signup" name="input_username_signup" type="text" placeholder="Username" required>
        <input class="input_password_signup" name="input_password_signup" type="password" placeholder="Password" required>
        <button class="button_submit_signup" name="button_submit_signup" type="submit">Sign Up</button>
        <a class="link_login" href="/sm/auth/login.php">Login</a>
    </form>
</div>

<?php require_once __dir__ . '/../includes/footer.php'; ?>