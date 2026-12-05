<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require_once __DIR__ . '/inc/data.inc.php';
//Логика
$menu = getMenu($leftMenu);
ob_start();
getTable($cols, $rows, $color);
$table = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Таблица умножения</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><?php include __DIR__ . '/inc/top.inc.php'; ?></header>
  <section>
    <h1>Таблица умножения</h1>
    <form>
      <label>Количество колонок: </label><br>
      <input name="cols" type="number" min="1" max="100" step="1" inputmode="numeric" required><br>
      <label>Количество строк: </label><br>
      <input name="rows" type="number" min="1" max="100" step="1" inputmode="numeric" required><br>
      <label>Цвет: </label><br>
      <input name="color" type="color" value="#ff0000" list="listColors">
      <datalist id="listColors">
        <option>#ff0000</option>
        <option>#00ff00</option>
        <option>#0000ff</option>
      </datalist>
      <br><br>
      <input type="submit" value="Создать">
    </form>
    <br>
    <?= $table ?>
  </section>
  <nav><?php include __DIR__ . '/inc/menu.inc.php'; ?></nav>
  <footer><?php include __DIR__ . '/inc/bottom.inc.php'; ?></footer>
</body>
</html>
