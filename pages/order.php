<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error   = "";
$success = "";

if (isset($_POST['submit'])) {
    $service_id = $_POST['service_id'];
    $date       = $_POST['date'];
    $payment    = $_POST['payment'];

    if (empty($service_id) || empty($date) || empty($payment)) {
        $error = "Заполните все поля!";
    } else {
        $sql = "INSERT INTO requests (user_id, service_id, date, payment)
                VALUES ('$user_id', '$service_id', '$date', '$payment')";
        if (mysqli_query($conn, $sql)) {
            $success = "Заявка успешно подана!";
        } else {
            $error = mysqli_error($conn);
        }
    }
}

$services = mysqli_query($conn, "SELECT * FROM services");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Подать заявку</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow p-4">
          <h2 class="text-center mb-4">Подать заявку</h2>
          <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>
          <?php if ($success): ?>
            <div class="alert alert-success">
              <?= $success ?> <a href="cabinet.php">В кабинет</a>
            </div>
          <?php endif; ?>
          <form action="" method="post">
            <div class="mb-3">
              <label class="form-label">Услуга</label>
              <select name="service_id" class="form-select">
                <option value="">Выберите услугу</option>
                <?php while ($s = mysqli_fetch_assoc($services)): ?>
                  <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Дата</label>
              <input type="date" name="date" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">Способ оплаты</label>
              <select name="payment" class="form-select">
                <option value="">Выберите способ</option>
                <option value="Онлайн">Онлайн</option>
                <option value="В терминале">В терминале</option>
              </select>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Отправить заявку</button>
          </form>
          <p class="text-center mt-3">
            <a href="cabinet.php">← Назад в кабинет</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
