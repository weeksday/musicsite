<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}
if (!empty($_SESSION["ID"])) {
    $UID = $_SESSION["ID"];
    $UID = (int)$UID;
}
if (!empty($_SESSION["UNAME"])) {
    $UNAME = $_SESSION["UNAME"];
}
?>