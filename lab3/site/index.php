<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require_once __DIR__ . '/inc/data.inc.php';

// Логика
$menu = getMenu($leftMenu);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Сайт нашей школы</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <?php include __DIR__ . '/inc/top.inc.php'; ?>
  </header>
  <section>
    <h1>Добро пожаловать на наш сайт!</h1>
    <?php include __DIR__ . '/inc/index.inc.php'; ?>
  </section>
  <nav>
    <?php include __DIR__ . '/inc/menu.inc.php'; ?>
  </nav>
  <footer>
    <?php include __DIR__ . '/inc/bottom.inc.php'; ?>
  </footer>
</body>
</html>