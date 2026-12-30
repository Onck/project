<?php
$title_page = "Chat";
require_once __dir__ . '/../../includes/header.php';
echo '.button_navbar_bottom_icon_chat {background: var(--cyan); color: black;} .color_text_navbar_bottom_chat { font-weight: bold;}';
require_once __dir__ . '/../../includes/center.php';
require_once __dir__ . '/../../includes/navbar_top.php';
require_once __dir__ . '/../../includes/menu.php';
require_once __dir__ . '/../../includes/navbar_bottom.php';
?>

<div class="page">
    <?= $contact ?>
</div>

<?php require_once __dir__ . '/../../includes/footer.php'; ?>  