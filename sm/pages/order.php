<?php
$title_page = "Order";
require_once __dir__ . '/../includes/header.php';
echo '.button_navbar_bottom_icon_order {background: var(--cyan); color: black;} .color_text_navbar_bottom_order { font-weight: bold;}';
require_once __dir__ . '/../includes/center.php';
require_once __dir__ . '/../includes/navbar_top.php';
require_once __dir__ . '/../includes/menu.php';
require_once __dir__ . '/../includes/navbar_bottom.php';
?>

<div class="page_order">
    <table class="table_order">
        <tr>
            <th>No</th>
            <th>Merk & type HP</th>
            <th>Problem</th>
            <th>No. order</th>
            <th>Status</th>
        </tr>
        <?php 
            if (isset($_SESSION['id_user'])) { 
                echo $data_table_order;
            } else { ?>
        <tr>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
            <td>-</td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php require_once __dir__ . '/../includes/footer.php'; ?>  