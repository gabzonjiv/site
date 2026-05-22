<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (isset($_POST['change_status'])) {
    $id     = $_POST['request_id'];
    $status = $_POST['status'];
    mysqli_query($conn, "UPDATE requests SET status='$status' WHERE id=$id");
}

$sql    = "SELECT requests.id, users.fio, services.name, requests.date, requests.payment, requests.status
           FROM requests
           JOIN users ON requests.user_id = users.id
           JOIN services ON requests.service_id = services.id
           ORDER BY requests.id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Панель администратора</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4>Панель администратора</h4>
      <a href="logout.php" class="btn btn-outline-danger btn-sm">Выйти</a>
    </div>

    <table class="table table-bordered bg-white">
      <thead>
        <tr>
          <th>#</th>
          <th>Пользователь</th>
          <th>Услуга</th>
          <th>Дата</th>
          <th>Оплата</th>
          <th>Статус</th>
          <th>Изменить статус</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['fio'] ?></td>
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
            <td>
              <form method="post">
                <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
                <select name="status" class="form-select form-select-sm d-inline w-auto">
                  <option value="Новая" <?= $row['status']=='Новая' ? 'selected' : '' ?>>Новая</option>
                  <option value="В обработке" <?= $row['status']=='В обработке' ? 'selected' : '' ?>>В обработке</option>
                  <option value="Готово" <?= $row['status']=='Готово' ? 'selected' : '' ?>>Готово</option>
                </select>
                <button type="submit" name="change_status" class="btn btn-sm btn-primary">Сохранить</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

  </div>
</body>
</html>
