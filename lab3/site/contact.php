<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require_once __DIR__ . '/inc/data.inc.php';

$menu = getMenu($leftMenu);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Контакты</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><?php include __DIR__ . '/inc/top.inc.php'; ?></header>
  <section>
    <h1>Обратная связь</h1>
    <h2>Адрес</h2>
    <address>123456 Москва, Малый Американский переулок 21</address>
    <h2>Задайте вопрос</h2>
    <form method="post">
      <label>Тема письма: </label><br>
      <input name="subject" type="text" size="50" maxlength="100" required><br>
      <label>Содержание: </label><br>
      <textarea name="body" cols="50" rows="10" maxlength="2000" required></textarea><br><br>
      <input type="submit" value="Отправить">
    </form>
  </section>
  <nav><?php include __DIR__ . '/inc/menu.inc.php'; ?></nav>
  <footer><?php include __DIR__ . '/inc/bottom.inc.php'; ?></footer>
</body>
</html>
