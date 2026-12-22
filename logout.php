<?php 
if (!isset($_SESSION)){
    session_start();
}
$_SESSION = [];
session_destroy();
$url = ("/index.php");
header('Location: '.$url);
exit;
?>