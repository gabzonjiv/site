<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$fio     = $_SESSION['user_fio'];
$user_id = $_SESSION['user_id'];

$sql    = "SELECT requests.id, services.name, requests.date, requests.payment, requests.status
           FROM requests
           JOIN services ON requests.service_id = services.id
           WHERE requests.user_id = $user_id";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Личный кабинет</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container mt-4">

    <div class="card shadow p-3 mb-4">
      <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Добро пожаловать, <?= $fio ?>!</h5>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Выйти</a>
      </div>
    </div>

    <a href="order.php" class="btn btn-primary mb-4">+ Подать заявку</a>

    <h5>Мои заявки</h5>

    <?php if (mysqli_num_rows($result) == 0): ?>
      <p class="text-muted">У вас пока нет заявок.</p>
    <?php else: ?>
      <table class="table table-bordered bg-white">
        <thead>
          <tr>
            <th>#</th>
            <th>Услуга</th>
            <th>Дата</th>
            <th>Оплата</th>
            <th>Статус</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['name'] ?></td>
              <td><?= $row['date'] ?></td>
              <td><?= $row['payment'] ?></td>
              <td>
                <?php if ($row['status'] == 'Новая'): ?>
                  <span class="badge bg-secondary">Новая</span>
                <?php elseif ($row['status'] == 'В обработке'): ?>
                  <span class="badge bg-warning text-dark">В обработке</span>
                <?php else: ?>
                  <span class="badge bg-success">Готово</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>

  </div>
</body>
</html>
