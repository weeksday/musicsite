<?php 
$link = mysqli_connect('localhost', 'DB_USER', 'DB_PASSWORD', 'DB_NAME');
if ($link) {
    $link->set_charset('utf8mb4');
}
?>