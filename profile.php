<?php require("includes/bd.php"); require("includes/connection.php"); require("includes/check.php");
$UID = (int)$UID;?>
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
            <li><a href="logout.php">Выйти</a></li>
        </ul>
        <?php
        if ($link == false){                                            //чекаем подключение
            print("Ошибка: Невозможно подключиться к MySQL " . mysqli_connect_error());
        }
        else{
            $sql = 'SELECT * FROM users WHERE iduser = "'. $_SESSION["ID"]. '"';
            $result = mysqli_query($link, $sql);    
            if ($result == false) {
                print("Произошла ошибка при выполнении запроса");
            } else {
                $row = mysqli_fetch_assoc($result);
                print '<h2> Профиль пользователя '. htmlspecialchars($row["username"] ?? '', ENT_QUOTES, 'UTF-8'). '</h2>' ;
            }
        }
        ?>
        <h2>Мои статьи</h2>
        <ul class="menu-main">
        <?php
        $sql1 = "SELECT * FROM `article` WHERE `autor` = $UID";
        $result1 = mysqli_query($link, $sql1);
        if ($result1 == false) {
            print("Произошла ошибка при выполнении запроса");
        } else {
            while($row1 = mysqli_fetch_assoc($result1)) {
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
                    <a href="editart.php?idarticle='. (int)$row1["idarticle"] .'" class="choise">
                        <div class="choise">
                            <h4>Название</h4>
                            <h5>'. htmlspecialchars($row1["title"] ?? '', ENT_QUOTES, 'UTF-8'). '</h5>
                            <h4>Тема</h4>
                            <h5>'. $arttheme. '</h5>
                            <h5>Статус: '. $status.'</h5>
                        </div>
                    </a>
                </li>';
            }
        }
        ?>
        </ul>
        <div class="knopki">
            <a href="create.php">
                <button>
                    <p>Создать новую статью</p>
                </button>
            </a>
            <a href="delete.php">
                <button>
                    <p>Удалить аккаунт</p>
                </button>
            </a>
        </div>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>