<?php
$title_page = "Chat";
require_once __dir__ . '/../../includes/header.php';
require_once __dir__ . '/../../includes/center.php';
?>

<div class="page" id="page_chat">
    <?= $back_and_name ?>
    <button class="button_delete_chat" onclick="window.location.href='/sm/assets/php/logic.php?delete_chat=1'" name="button_delete_chat">🗑️</button>
    <?= $message ?>
    <form class="container_column_input_chat" action="/sm/assets/php/logic.php" method="POST">
        <textarea class="column_input_chat" name="column_input_chat" type="text" placeholder="Chat..." required></textarea>
        <button class="button_sent_chat" name="button_sent_chat" type="submit">➤</button>
    </form>
</div>

<?php require_once __dir__ . '/../../includes/footer.php'; ?>  