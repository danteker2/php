<?php
declare(strict_types=1);

// Логика: обработка формы
$result = null;
$num1 = '';
$num2 = '';
$operator = '+';
$resultMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$num1 = trim(strip_tags($_POST['num1'] ?? ''));
	$num2 = trim(strip_tags($_POST['num2'] ?? ''));
	$operator = trim(strip_tags($_POST['operator'] ?? ''));

	if (is_numeric($num1) && is_numeric($num2)) {
		$result = calculate((float) $num1, $operator, (float) $num2);
	} else {
		$result = 'Введите числовые значения!';
	}

	$resultMessage = is_string($result)
		? htmlspecialchars($result)
		: htmlspecialchars("$num1 $operator $num2 = $result");
}
?>
<form action="<?= $_SERVER['REQUEST_URI'] ?>" method="post">
  <label>Число 1:</label><br>
  <input name="num1" type="number" step="any" inputmode="decimal" value="<?= htmlspecialchars($num1) ?>" required><br>
  <label>Оператор: </label><br>
  <select name="operator">
    <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
    <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
    <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
    <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
  </select><br>
  <label>Число 2: </label><br>
  <input name="num2" type="number" step="any" inputmode="decimal" value="<?= htmlspecialchars($num2) ?>" required><br><br>
  <input type="submit" value="Считать">
</form>
<p><?= $resultMessage ?></p>
