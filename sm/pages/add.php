<?php
$title_page = "Add";
require_once __dir__ . '/../includes/header.php';
echo '.navbar_bottom_add {background: var(--cyan);';
require_once __dir__ . '/../includes/center.php';
require_once __dir__ . '/../includes/navbar_top.php';
require_once __dir__ . '/../includes/menu.php';
require_once __dir__ . '/../includes/navbar_bottom.php';
?>

<div class="page_add">
    <form class="container_input_add" action="/sm/assets/php/logic.php" method="POST">
        <input class="input_add" name="input_merk_and_type_hp_add" type="text" placeholder="Merk &amp; Type HP" required>
        <input class="input_add" name="input_problem_add" type="text" placeholder="Problem" required>
        <input class="input_add" name="input_address_add" type="text" placeholder="Address" required>
        <textarea class="input_message_add" name="input_message_add" placeholder="Message..." required></textarea>
        <button class="submit_order_add" name="submit_order_add" type="submit">Sent</button>
    </form>
</div>

<?php require_once __dir__ . '/../includes/footer.php'; ?>  