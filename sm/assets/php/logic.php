<?php
$duration = 123456789;
ini_set('session.gc_maxlifetime', $duration);
session_set_cookie_params([
    'lifetime' => $duration,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

date_default_timezone_set('Asia/Jakarta');

require_once __dir__ . '/../../config/connection.php';

function t($title_page) {
    return $title_page;
}

function path($path) {
    return $path;
}


$full_name = '';

if (isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'] ?? '';
    $full_name = $_SESSION['full_name'] ?? '';
    $role = $_SESSION['role'] ?? '';
    if (isset($_GET['id_tujuan']) && $_GET['id_tujuan'] !== '') {
        $id_tujuan = $_SESSION['id_tujuan'] = $_GET['id_tujuan'];
    }
    $id_tujuan = $_SESSION['id_tujuan'] ?? '';
}



if (isset($_POST['button_submit_signup'])) {
    $input_full_name_signup = $_POST['input_full_name_signup'];
    $input_no_hp_wa_signup = $_POST['input_no_hp_wa_signup'];
    $input_username_signup = $_POST['input_username_signup'];
    $input_password_signup = $_POST['input_password_signup'];
    $role = 'user';
    
    mysqli_query (
        $conn, "INSERT INTO t_users (
            full_name, 
            no_hp_wa, 
            username, 
            password,
            role
        ) VALUES (
            '$input_full_name_signup', 
            '$input_no_hp_wa_signup', 
            '$input_username_signup', 
            '$input_password_signup',
            '$role'
        )"
    );

    header ("location: /sm/auth/login.php");
    exit;
}

if (isset($_POST['button_submit_login'])) {
    $input_username_login = $_POST['input_username_login'];
    $input_password_login = $_POST['input_password_login'];

    $verification = mysqli_fetch_assoc ( 
        mysqli_query (
            $conn, "SELECT * FROM t_users WHERE 
            username = '$input_username_login' AND 
            password = '$input_password_login'"
        )
    );
    if ($verification) {
        $_SESSION['id_user'] = $verification['id_user'];
        $_SESSION['role'] = $verification['role'];
        $_SESSION['full_name'] = $verification['full_name'];
        header ("location: /sm/pages/home.php");
        exit;
    } else {
        header ("location: /sm/auth/login.php");
        exit;
    }
}


if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    
}

if (isset($_POST['submit_order_add'])) {
    if (!isset($_SESSION['id_user'])) {
        header ("location: /sm/auth/login.php");
        exit;
    }
    
    $input_merk_and_type_hp_add = $_POST['input_merk_and_type_hp_add'];
    $input_problem_add          = $_POST['input_problem_add'];
    $input_address_add          = $_POST['input_address_add'];
    $input_message_add          = $_POST['input_message_add'];
    $no_order = 'SM' . date('YmdHis');
    $status = 'Process';

    mysqli_query (
        $conn, "INSERT INTO t_order (
            id_user,
            merk_and_type_hp, 
            problem, 
            address, 
            message,
            no_order,
            status
        ) VALUES (
            '$id_user',
            '$input_merk_and_type_hp_add', 
            '$input_problem_add', 
            '$input_address_add', 
            '$input_message_add',
            '$no_order',
            '$status'
        )"
    );

    header ("Location: /sm/pages/add.php");
    exit;
}

$data_table_order = "";
if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] == 'admin') {
        $results = mysqli_query($conn, "SELECT * FROM t_order");

        $no_table = 1;
    
        while ($row = mysqli_fetch_assoc($results)) {
            $data_table_order .=
            '<tr><td>'. $no_table++ .
            '</td><td>'. $row['merk_and_type_hp'].
            '</td><td>'. $row['problem'].
            '</td><td>'. $row['no_order'].
            '</td><td>'. $row['status'].
            '</td></tr>';
        }
    } 
    
    if ($_SESSION['role'] == 'user') {
        $results = mysqli_query($conn, "SELECT * FROM t_order WHERE id_user = '$id_user'");
    
        $no_table = 1;
    
        while ($row = mysqli_fetch_assoc($results)) {
            $data_table_order .=
            '<tr><td>'. $no_table++ .
            '</td><td>'. $row['merk_and_type_hp'].
            '</td><td>'. $row['problem'].
            '</td><td>'. $row['no_order'].
            '</td><td>'. $row['status'].
            '</td></tr>';
        }
    }
}

$contact = '';
$back_and_name = '';

if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] == 'admin') {
        $out_contact = mysqli_query($conn, "SELECT * FROM t_users");

        while ($while_contact = mysqli_fetch_assoc($out_contact)) {
            if (isset($_SESSION['id_tujuan']) && $while_contact['id_user'] === $_SESSION['id_tujuan']) {
                $back_and_name = '<button class="button_back" onclick="window.location.href=\'/sm/pages/chat/contact.php\'"><&nbsp;&nbsp;' . $while_contact['full_name'] . '</button>';
            }
            if($while_contact['role'] == 'admin') {
                continue;
            }
            
            $contact .=
                '<div class="container_foto_more_profil_chat">
                    <div class="foto_profil_chat">👤</div>
                    <button class="more_profil_chat" onclick="window.location.href=\'/sm/pages/chat/cht.php?id_tujuan=' . $while_contact['id_user'] . '\'">' . $while_contact['full_name'] . '</button>
                </div>';
        }
    }
    

    if ($_SESSION['role'] == 'user') {
        $out_contact = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM t_users WHERE role = 'admin'"));
        
        $back_and_name = '<button class="button_back" onclick="window.location.href=\'/sm/pages/chat/contact.php\'"><&nbsp;&nbsp;Admin</button>';
        
        $contact .=
            '<div class="container_foto_more_profil_chat">
                <div class="foto_profil_chat">👤</div>
                <button class="more_profil_chat" onclick="window.location.href=\'/sm/pages/chat/cht.php?id_tujuan=' . $out_contact['id_user'] . '\'">Admin</button>
            </div>';
    }
} else {
    $contact = '<button class="button_never_login" onclick="window.location.href=\'/sm/auth/login.php\'">Login</button>';
}


if (isset($_POST['button_sent_chat'])) {
    if (!isset($_SESSION['id_user'])) {
        header ("location: /sm/auth/login.php");
        exit;
    }
    $column_input_chat = $_POST['column_input_chat'];

    mysqli_query (
        $conn, "INSERT INTO t_chat (
            id_user,
            message,
            id_tujuan
        ) VALUES (
            '$id_user',
            '$column_input_chat',
            '$id_tujuan'
        )"
    );

    header ("location: /sm/pages/chat/cht.php");
    exit;
}

if (isset($_GET['delete_chat'])) {
    if (!isset($_SESSION['id_user'])) {
        header ("location: /sm/pages/chat/cht.php");
        exit;
    }

    mysqli_query ($conn, "DELETE FROM t_chat WHERE (id_user = '$id_user' AND id_tujuan = '$id_tujuan') OR (id_user = '$id_tujuan' AND id_tujuan = '$id_user')");

    header ("location: /sm/pages/chat/cht.php");
    exit;
}

$message = "";
if (isset($_SESSION['id_user'])) {
    $out_chat = mysqli_query ( 
    $conn, "SELECT * FROM t_chat WHERE (
    id_user = '$id_user' AND id_tujuan = '$id_tujuan'
    ) OR (
    id_user = '$id_tujuan' AND id_tujuan = '$id_user'
    ) ORDER BY id_chat ASC");
    
    while ($chat = mysqli_fetch_assoc($out_chat)) {
        $chating = ($chat['id_user'] == $_SESSION['id_user']) ? 'out_message' : 'in_message';
        $message .= '<div class="'. $chating .'">' . $chat['message'] . '</div>';
    }
}

?>