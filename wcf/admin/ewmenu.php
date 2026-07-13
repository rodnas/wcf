<!-- Begin Main Menu -->
<?php $RootMenu = new cMenu(EW_MENUBAR_ID) ?>
<?php

// Generate all menu items
$RootMenu->IsRoot = TRUE;
$RootMenu->AddMenuItem(20, "mi_core_content", $Language->MenuPhrase("20", "MenuText"), "core_contentlist.php", -1, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}core_content'), FALSE);
$RootMenu->AddMenuItem(22, "mi_writeus", $Language->MenuPhrase("22", "MenuText"), "writeuslist.php", -1, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}writeus'), FALSE);
$RootMenu->AddMenuItem(14, "mci_Admin", $Language->MenuPhrase("14", "MenuText"), "", -1, "", TRUE, FALSE, TRUE);
$RootMenu->AddMenuItem(1, "mi_core_content_type", $Language->MenuPhrase("1", "MenuText"), "core_content_typelist.php", 14, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}core_content_type'), FALSE);
$RootMenu->AddMenuItem(7, "mi_core_page", $Language->MenuPhrase("7", "MenuText"), "core_pagelist.php", 14, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}core_page'), FALSE);
$RootMenu->AddMenuItem(8, "mi_core_page_part", $Language->MenuPhrase("8", "MenuText"), "core_page_partlist.php", 14, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}core_page_part'), FALSE);
$RootMenu->AddMenuItem(6, "mi_core_language", $Language->MenuPhrase("6", "MenuText"), "core_languagelist.php", 14, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}core_language'), FALSE);
$RootMenu->AddMenuItem(10, "mi_core_system", $Language->MenuPhrase("10", "MenuText"), "core_systemlist.php", 14, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}core_system'), FALSE);
$RootMenu->AddMenuItem(9, "mi_core_status", $Language->MenuPhrase("9", "MenuText"), "core_statuslist.php", 14, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}core_status'), FALSE);
$RootMenu->AddMenuItem(12, "mi_core_users", $Language->MenuPhrase("12", "MenuText"), "core_userslist.php", 14, "", AllowListMenu('{50F03185-E410-4147-AB84-3A88BCD826DB}core_users'), FALSE);
$RootMenu->AddMenuItem(3, "mi_core_groups", $Language->MenuPhrase("3", "MenuText"), "core_groupslist.php", 14, "", (@$_SESSION[EW_SESSION_USER_LEVEL] & EW_ALLOW_ADMIN) == EW_ALLOW_ADMIN, FALSE);
$RootMenu->AddMenuItem(-1, "mi_logout", $Language->Phrase("Logout"), "logout.php", -1, "", IsLoggedIn());
$RootMenu->AddMenuItem(-1, "mi_login", $Language->Phrase("Login"), "login.php", -1, "", !IsLoggedIn() && substr(@$_SERVER["URL"], -1 * strlen("login.php")) <> "login.php");
$RootMenu->Render();
?>
<!-- End Main Menu -->
