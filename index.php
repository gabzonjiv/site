<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Городской центр услуг</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row align-items-center">

      <div class="col-md-6">
        <h1 class="display-5 fw-bold">Городской центр услуг</h1>
        <p class="text-muted fs-5 mt-3">
          Запись на государственные услуги онлайн.<br>
          Быстро, удобно, без очередей.
        </p>
        <ul class="mt-4" style="list-style:none; padding:0;">
          <li class="mb-2">✅ Замена паспорта</li>
          <li class="mb-2">✅ Справка о несудимости</li>
          <li class="mb-2">✅ Выписка из ЕГРН</li>
        </ul>
      </div>

      <div class="col-md-6">
        <div class="card shadow p-4">
          <h4 class="text-center mb-4">Войдите в аккаунт</h4>
          <form action="pages/login.php" method="post">
            <div class="mb-3">
              <label class="form-label">Логин</label>
              <input type="text" name="login" class="form-control" placeholder="Ваш логин">
            </div>
            <div class="mb-3">
              <label class="form-label">Пароль</label>
              <input type="password" name="password" class="form-control" placeholder="Ваш пароль">
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Войти</button>
          </form>
          <hr>
          <p class="text-center mb-0">
            Нет аккаунта? <a href="pages/register.php">Зарегистрироваться</a>
          </p>
        </div>
      </div>

    </div>
  </div>

</body>
</html>
