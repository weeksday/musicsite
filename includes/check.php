<?php
if (empty($_SESSION["ID"])){
    $url = ("/login.php");
    header('Location: '.$url);
    exit;
}
?>