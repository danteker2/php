<?php
declare(strict_types=1);

/**
 * Выполняет арифметическую операцию над двумя числами.
 *
 * @param float $num1 Первое число
 * @param string $operator Оператор: '+', '-', '*', '/'
 * @param float $num2 Второе число
 * @return float|string Результат вычисления или строка с сообщением об ошибке
 */
function calculate(float $num1, string $operator, float $num2): float|string
{
	return match ($operator) {
		'+' => $num1 + $num2,
		'-' => $num1 - $num2,
		'*' => $num1 * $num2,
		'/' => $num2 == 0.0 ? 'На ноль делить нельзя!' : $num1 / $num2,
		default => 'Неизвестный оператор!',
	};
}

// Логика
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
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Калькулятор</title>
</head>
<body>
	<h1>Калькулятор</h1>
	<p><?= $resultMessage ?></p>

	<form action="<?= $_SERVER['PHP_SELF'] ?>" method="post">
		<p><label for="num1">Число 1</label><br>
		<input type="number" step="any" inputmode="decimal" name="num1" id="num1" value="<?= htmlspecialchars($num1) ?>" required></p>

		<p><label for="operator">Оператор</label><br>
		<select name="operator" id="operator">
			<option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
			<option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
			<option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
			<option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
		</select></p>

		<p><label for="num2">Число 2</label><br>
		<input type="number" step="any" inputmode="decimal" name="num2" id="num2" value="<?= htmlspecialchars($num2) ?>" required></p>

		<button type="submit">Считать!</button>
	</form>
</body>
</html>
