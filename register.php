<?php
require("includes/bd.php");
require("includes/connection.php");
$UID = (int)$UID;?>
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
        <div class="formes">
            <h2>Регистрация</h2>
            <form method="post">
                <p><label for="user_login">Имя пользователя<br>
                    <input id="username" name="username" type="text">
                </label></p>
                <p><label for="user_pass">Пароль<br>
                    <input id="password" name="password" type="password">
                </label></p> 
                <p><label for="user_login">Электронная почта<br>
                    <input id="username" name="email" type="text">
                </label></p>
                <p class="submit"><input class="button" name="login" type= "submit" value="Регистрация"></p>
                <p class="regtext">Не вводите сюда свои настоящие пароли, сайт ещё не защищён</p>
                <p class="regtext">Уже зарегистрированы? <a href="login.php" class="reglink">Вход</a></p>
            </form>
        </div>
            <?php
            if (!empty($_POST)) {
                $username = mysqli_real_escape_string($link, $_POST["username"] ?? '');
                $password = $_POST["password"] ?? '';
                $email = mysqli_real_escape_string($link, $_POST["email"] ?? '');
                $sqlcheck = 'SELECT * FROM users WHERE username = "'. $username. '" OR usermail = "'. $email. '"';
                $resultcheck = mysqli_query($link, $sqlcheck);
                $rowcheck = mysqli_fetch_assoc($resultcheck);
                if ($link == false){
                    print("Ошибка: Невозможно подключиться к MySQL " . mysqli_connect_error());
                } elseif (isset($rowcheck["iduser"])){
                    print("Пользователь с таким именем или почтой уже существует");
                } elseif (empty ($username) || empty ($password) || empty ($email)){
                    print("Заполните поля");
                } elseif (mb_strlen($username) < 3 || mb_strlen($username) > 16) {
                    print("Имя должно содержать больше 3 и меньше 16 символов");
                } elseif (mb_strlen($password) < 8 || mb_strlen($password) > 16) {
                    print("Пароль должен содержать больше 8 и меньше 16 символов");
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
                    print("Почта не корректна");
                } else{
                    $password = password_hash($password, PASSWORD_DEFAULT);
                    $sql = 'INSERT INTO `users`(`username`, `password`, `usermail`) VALUES ("'. $username. '", "'. $password. '", "'. $email. '")';
                    $result = mysqli_query($link, $sql);
                    if ($result == false) {
                        print("Произошла ошибка при выполнении запроса");
                    } else {
                        print("Пользователь успешно зарегистрирован! Перейдите на страницу входа.");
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