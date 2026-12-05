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
  <title>Калькулятор</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header><?php include __DIR__ . '/inc/top.inc.php'; ?></header>
  <section>
    <h1>Калькулятор школьника</h1>
    <form>
      <label>Число 1:</label><br>
      <input name="num1" type="number" step="any" inputmode="decimal" required><br>
      <label>Оператор: </label><br>
      <select name="operator">
        <option value="+" selected>+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
      </select><br>
      <label>Число 2: </label><br>
      <input name="num2" type="number" step="any" inputmode="decimal" required><br><br>
      <input type="submit" value="Считать">
    </form>
  </section>
  <nav><?php include __DIR__ . '/inc/menu.inc.php'; ?></nav>
  <footer><?php include __DIR__ . '/inc/bottom.inc.php'; ?></footer>
</body>
</html>
