<?php
declare(strict_types=1);

/**
 * Меняет местами значения двух переменных, переданных по ссылке.
 *
 * @param int $a Первая переменная
 * @param int $b Вторая переменная
 * @return void
 */
$swap = function (int &$a, int &$b): void {
	$tmp = $a;
	$a = $b;
	$b = $tmp;
};

/**
 * Применяет функцию $callback к каждому элементу массива $arr.
 *
 * @param array $arr Исходный массив
 * @param callable $callback Функция, применяемая к каждому элементу
 * @return array Новый массив с изменёнными элементами
 */
function map(array $arr, callable $callback): array
{
	$result = [];
	foreach ($arr as $key => $value) {
		$result[$key] = $callback($value);
	}
	return $result;
}

// Логика
$a = 5;
$b = 8;
$before = "a = $a, b = $b";
$swap($a, $b);
$after = "a = $a, b = $b";
$checkB = var_export(5 === $b, true);
$checkA = var_export(8 === $a, true);

$numbers = [1, 2, 3, 4, 5];
$squares = map($numbers, fn(int $n): int => $n ** 2);
$numbersStr = implode(', ', $numbers);
$squaresStr = implode(', ', $squares);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с функциями</title>
</head>
<body>
	<h1>Работа с функциями</h1>

	<h2>Анонимная функция $swap</h2>
	<p>До обмена: <?= $before ?></p>
	<p>После обмена: <?= $after ?></p>
	<p>5 === $b: <?= $checkB ?>; 8 === $a: <?= $checkA ?></p>

	<h2>Функция map и стрелочная функция</h2>
	<p>Исходный массив: <?= $numbersStr ?></p>
	<p>Квадраты чисел: <?= $squaresStr ?></p>
</body>
</html>