<?php require("includes/connection.php"); require("includes/bd.php");
$sqluser = 'SELECT * FROM `users` WHERE iduser = '. $_GET["ID"];
$resultuser= mysqli_query($link, $sqluser);
$rowuser = mysqli_fetch_assoc($resultuser);
$UID = (int)$UID;
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/styles.css">
        <title>musicsite</title>
    </head>
    <body>
        <h1>Музыкальный сайт</h1>
        <ul class="menu-main">
            <li><a href="articles.php">Статьи</a></li>
            <li><a href="index.php">Меню сайта</a></li>
            <?php
            if (isset($UID)) {
                print '<li><a href="profile.php">Профиль</a></li>';
            } else {
                print '<li><a href="login.php">Войти</a></li>';
            }
            ?>
        </ul>
        <h2>Профиль пользователя <?php print $rowuser["username"] ?></h2>
        <h3>Статьи</h3>
        <ul class="menu-main">
        <?php
            $sql1 = 'SELECT * FROM `article` WHERE autor ='. $_GET["ID"];
            $result1 = mysqli_query($link, $sql1);
            if ($result1 == false) {
                print("Произошла ошибка при выполнении запроса");
                print $sql1;
            } else {
                while($row1 = mysqli_fetch_assoc($result1)) {
                    if ($row1["status"] == 1) {
                        if ($row1["theme"] == '1') {
                            $arttheme = 'Новости';
                        } elseif ($row1["theme"] == '2') {
                            $arttheme = 'Музыкальные инструменты';
                        } elseif ($row1["theme"] == '3') {
                            $arttheme = 'Инструмены обработки звука';
                        } else {
                            $arttheme = 'Нотная грамота';
                        }
                        if ($row1["status"] == '0') {
                            $status = 'Не опубликована';
                        } else{
                            $status = 'Опубликована';
                        }
                        print '<li>
                            <a href= "editart.php?idarticle='; print $row1["idarticle"]. '" class="choise">
                                <div class="choise">
                                    <h4>Название</h4>
                                    <h5>'. $row1["title"]. '</h5>
                                    <h4>Тема</h4>
                                    <h5>'. $arttheme. '</h5>
                                    <h5>Статус: '. $status.'</h5>
                                </div>
                            </a>
                        </li>';
                    }
                }
            }
            ?>
        </ul>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>