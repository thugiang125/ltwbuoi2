<?php

function sanitize($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

// Lấy dữ liệu từ GET
$get = [
    'title'     => $_GET['title']     ?? '',
    'author'    => $_GET['author']    ?? '',
    'publisher' => $_GET['publisher'] ?? '',
    'year'      => $_GET['year']      ?? '',
];
foreach ($get as $k => $v) {
    $get[$k] = sanitize($v);
}

// Lấy dữ liệu từ POST
$post = [
    'title'     => $_POST['title']     ?? '',
    'author'    => $_POST['author']    ?? '',
    'publisher' => $_POST['publisher'] ?? '',
    'year'      => $_POST['year']      ?? '',
];
foreach ($post as $k => $v) {
    $post[$k] = sanitize($v);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title>Form GET & POST – Book</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    form { border: 1px solid #ccc; padding: 16px; border-radius: 8px; margin-bottom: 20px; width: 300px; float: left; margin-right: 20px; }
    h2 { margin-top: 0; }
    label { display: block; margin-top: 8px; }
    input { width: 100%; padding: 6px; margin-top: 4px; }
    button { margin-top: 10px; padding: 8px 12px; }
    .result { clear: both; margin-top: 40px; display: flex; gap: 20px; }
    .box { border: 1px solid #ccc; padding: 16px; border-radius: 8px; width: 300px; }
    .box h3 { margin-top: 0; }
  </style>
</head>
<body>
  <h1>📝Form sách dùng GET và POST</h1>

  <form method="get">
    <h2>Form dùng GET</h2>
    <label>Tên sách:
      <input type="text" name="title" value="<?= $get['title'] ?>">
    </label>
    <label>Tác giả:
      <input type="text" name="author" value="<?= $get['author'] ?>">
    </label>
    <label>Nhà xuất bản:
      <input type="text" name="publisher" value="<?= $get['publisher'] ?>">
    </label>
    <label>Năm xuất bản:
      <input type="number" name="year" value="<?= $get['year'] ?>">
    </label>
    <button type="submit">Gửi</button>
  </form>

  <form method="post">
    <h2>Form dùng POST</h2>
    <label>Tên sách:
      <input type="text" name="title" value="<?= $post['title'] ?>">
    </label>
    <label>Tác giả:
      <input type="text" name="author" value="<?= $post['author'] ?>">
    </label>
    <label>Nhà xuất bản:
      <input type="text" name="publisher" value="<?= $post['publisher'] ?>">
    </label>
    <label>Năm xuất bản:
      <input type="number" name="year" value="<?= $post['year'] ?>">
    </label>
    <button type="submit">Gửi</button>
  </form>

  <div class="result">
    <div class="box">
      <h3>Dữ liệu qua GET:</h3>
      <p>Tên sách: <?= $get['title'] ?></p>
      <p>Tác giả: <?= $get['author'] ?></p>
      <p>Nhà xuất bản: <?= $get['publisher'] ?></p>
      <p>Năm xuất bản: <?= $get['year'] ?></p>
    </div>

    <div class="box">
      <h3>Dữ liệu qua POST:</h3>
      <p>Tên sách: <?= $post['title'] ?></p>
      <p>Tác giả: <?= $post['author'] ?></p>
      <p>Nhà xuất bản: <?= $post['publisher'] ?></p>
      <p>Năm xuất bản: <?= $post['year'] ?></p>
    </div>
  </div>
</body>
</html>
