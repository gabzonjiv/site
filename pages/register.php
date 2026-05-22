<?php
session_start();
require_once '../db.php';

$error   = "";
$success = "";

if (isset($_POST['submit'])) {
    $login    = $_POST['login'];
    $password = $_POST['password'];
    $fio      = $_POST['fio'];
    $phone    = $_POST['phone'];
    $email    = $_POST['email'];

    if (empty($login) || empty($password) || empty($fio) || empty($phone) || empty($email)) {
        $error = "Заполните все поля!";
    } elseif (strlen($login) < 6) {
        $error = "Логин минимум 6 символов!";
    } elseif (strlen($password) < 8) {
        $error = "Пароль минимум 8 символов!";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE login='$login'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Такой логин уже занят!";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql    = "INSERT INTO users (login, password, fio, phone, email)
                       VALUES ('$login', '$hashed', '$fio', '$phone', '$email')";
            if (mysqli_query($conn, $sql)) {
                $success = "Вы успешно зарегистрированы!";
            } else {
                $error = "Ошибка: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Регистрация</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow p-4">
          <h2 class="text-center mb-4">Регистрация</h2>
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?> <a href="login.php">Войти</a></div>
          <?php endif; ?>
          <form action="" method="post" id="regForm">
            <div class="mb-3">
              <label class="form-label">Логин</label>
              <input type="text" name="login" class="form-control" placeholder="Минимум 6 символов, латиница">
            </div>
            <div class="mb-3">
              <label class="form-label">Пароль</label>
              <input type="password" name="password" class="form-control" placeholder="Минимум 8 символов">
            </div>
            <div class="mb-3">
              <label class="form-label">ФИО</label>
              <input type="text" name="fio" class="form-control" placeholder="Иванов Иван Иванович">
            </div>
            <div class="mb-3">
              <label class="form-label">Телефон</label>
              <input type="text" name="phone" id="phone" class="form-control" placeholder="+7(999)000-00-00">
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="example@mail.ru">
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Зарегистрировать</button>
          </form>
          <p class="text-center mt-3">
            Уже есть аккаунт? <a href="login.php">Войти</a>
          </p>
        </div>
      </div>
    </div>
  </div>
  <script src="../js/validation.js"></script>
</body>
</html>
