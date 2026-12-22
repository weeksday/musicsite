<?php
require("includes/bd.php");
require("includes/connection.php");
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
            <?php
            if (isset($UID)) {
                print '<li><a href="profile.php">Профиль</a></li>';
            } else {
                print '<li><a href="login.php">Войти</a></li>';
            }
            ?>
        </ul>
        <div class="formes">
            <h2>Вход</h2>
            <form method="post">
                <p>Имя пользователя</p>
                <input name="username" type="text">
                <p>Пароль</p> 
                <input name="password" type="password">
                <p class="submit"><input class="button" name="login" type= "submit" value="Войти"></p>
                <p class="regtext">Еще не зарегистрированы? <a href="register.php" class="reglink">Регистрация</a></p>
            </form>
            <?php
            if (!empty($_POST)) {
                $username = mysqli_real_escape_string($link, $_POST["username"] ?? '');
                $password = $_POST["password"] ?? '';
                if ($link == false){                                            //чекаем подключение
                    print("Ошибка: Невозможно подключиться к MySQL " . mysqli_connect_error());
                } elseif (empty ($username) || empty ($password)){                //чекаем заполненность полей
                    print("Заполните поля");
                } else{                                                           //и если в полях всё хорошо, то ищем пользователя и сверяем данные
                    $sql = 'SELECT * FROM users WHERE username = "'. $username. '"';
                    $result = mysqli_query($link, $sql);
                    if ($result == false) {
                        print("Произошла ошибка при выполнении запроса");
                    } else {
                        $row = mysqli_fetch_assoc($result);
                        if ($row && password_verify($password, $row['password'])){
                            session_regenerate_id(true);
                            $_SESSION["ID"] = $row['iduser'];
                            $_SESSION["name"] = $row['username'];
                        } else{
                            print("Пользователь не найден");
                        }
                    }
                }
            }
            ?>
        </div>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>