<?php
declare(strict_types=1);

// Логика: обработка POST
$cols = 0;
$rows = 0;
$color = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$cols = abs((int) ($_POST['cols'] ?? 0));
	$rows = abs((int) ($_POST['rows'] ?? 0));
	$color = trim(strip_tags($_POST['color'] ?? ''));
}
$cols = ($cols) ? $cols : 10;
$rows = ($rows) ? $rows : 10;
$color = ($color) ? $color : '#ffff00';

ob_start();
drawTable($cols, $rows, $color);
$table = ob_get_clean();
?>
<form action="<?= $_SERVER['REQUEST_URI'] ?>" method="post">
  <label>Количество колонок: </label><br>
  <input name="cols" type="number" min="1" max="100" step="1" inputmode="numeric" value="<?= $cols ?>" required><br>
  <label>Количество строк: </label><br>
  <input name="rows" type="number" min="1" max="100" step="1" inputmode="numeric" value="<?= $rows ?>" required><br>
  <label>Цвет: </label><br>
  <input name="color" type="color" value="<?= htmlspecialchars($color) ?>" list="listColors">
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
