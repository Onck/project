<?php
$title_page = "Home";
require_once __dir__ . '/../includes/header.php';
echo '.button_navbar_bottom_icon_home {background: var(--cyan); color: black;} .color_text_navbar_bottom_home { font-weight: bold;}';
require_once __dir__ . '/../includes/center.php';
require_once __dir__ . '/../includes/navbar_top.php';
require_once __dir__ . '/../includes/menu.php';
require_once __dir__ . '/../includes/navbar_bottom.php';
?>

<div class="page">
    <div class="container_home1"></div>
    <div class="container_home2"></div>
</div>

<?php require_once __dir__ . '/../includes/footer.php'; ?>