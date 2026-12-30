<div class="navbar_top" id="navbar_top">
    <button class="navbar_top_menu" id="navbar_top_menu">☰</button>
    <h2 class="navbar_top_page_title"><?= t($title_page) ?></h2>
    <h3 class="navbar_top_full_name"> <?= $full_name ?> </h3>
    <button class="navbar_top_profil" id="navbar_top_profil">👤</button>
    <!--<button class="navbar_top_theme" id="navbar_top_theme">🏠</button>-->
</div>
<?php if (!isset($_SESSION['id_user'])) { ?>
    <div class="navbar_top_panel_menu_pofil" id="navbar_top_panel_menu_pofil">
        <button class="button_profil_menu_login" onclick="location.href='/sm/auth/login.php'; navbar_top_panel_menu_pofil.classList.remove('open'); profil_back.classList.remove('open');">Login</button>
        <button class="button_profil_menu_signup" onclick="location.href='/sm/auth/signup.php'; navbar_top_panel_menu_pofil.classList.remove('open'); profil_back.classList.remove('open');">Sign Up</button>
    </div>
    <div class="profil_back" id="profil_back"></div>
<?php } else { ?>
<div class="navbar_top_panel_menu_pofil" id="navbar_top_panel_menu_pofil">
    <button class="button_profil_menu_login" onclick="location.href='/sm/auth/login.php?logout=1'; navbar_top_panel_menu_pofil.classList.remove('open'); profil_back.classList.remove('open');">Logout</button>
</div>
<div class="profil_back" id="profil_back"></div>
<?php } ?>
