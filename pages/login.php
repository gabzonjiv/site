<?php
session_start();
require_once '../db.php';

$error = "";

if (isset($_POST['submit'])) {
    $login    = $_POST['login'];
    $password = $_POST['password'];

    if (empty($login) || empty($password)) {
        $error = "Заполните все поля!";
    } else {
        $sql    = "SELECT * FROM users WHERE login='$login'";
        $result = mysqli_query($conn, $sql);
        $user   = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['user_fio'] = $user['fio'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: cabinet.php");
            }
            exit;
        } else {
            $error = "Неверный логин или пароль!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Вход</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow p-4">
          <h2 class="text-center mb-4">Вход</h2>
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>
          <form action="" method="post">
            <div class="mb-3">
              <label class="form-label">Логин</label>
              <input type="text" name="login" class="form-control" placeholder="Ваш логин">
            </div>
            <div class="mb-3">
              <label class="form-label">Пароль</label>
              <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" placeholder="Ваш пароль">
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">👁</button>
              </div>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Войти</button>
          </form>
          <p class="text-center mt-3">
            Нет аккаунта? <a href="register.php">Регистрация</a>
          </p>
        </div>
      </div>
    </div>
  </div>
  <script>
  function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
  }
  </script>
</body>
</html>
