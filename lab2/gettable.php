<?php
declare(strict_types=1);

/**
 * Отрисовывает таблицу умножения в виде HTML-таблицы.
 *
 * @param int $cols Количество столбцов
 * @param int $rows Количество строк
 * @param string $color Фоновый цвет ячеек первой строки и первого столбца
 * @return int Общее число вызовов функции getTable()
 */
function getTable(int $cols = 10, int $rows = 10, string $color = 'yellow'): int
{
	static $count = 0;
	$count++;

	echo '<table>', PHP_EOL;
	for ($i = 1; $i <= $rows; $i++) {
		echo "\t<tr>", PHP_EOL;
		for ($j = 1; $j <= $cols; $j++) {
			if ($i === 1 || $j === 1) {
				echo "\t\t<th style='background-color: ", htmlspecialchars($color), "'>", $i * $j, '</th>', PHP_EOL;
			} else {
				echo "\t\t<td>", $i * $j, '</td>', PHP_EOL;
			}
		}
		echo "\t</tr>", PHP_EOL;
	}
	echo '</table>', PHP_EOL;

	return $count;
}

// Логика: перехватываем вывод функции в буфер, чтобы он оказался внутри <body>
ob_start();
getTable(5, 4, 'lightgreen');
getTable();
getTable(6);
$count = getTable(7, 5);
$tables = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Таблица умножения</title>
	<style>
		table { border: 2px solid black; border-collapse: collapse; margin-bottom: 20px; }
		th, td { padding: 10px; border: 1px solid black; }
		th { background-color: yellow; text-align: center; }
	</style>
</head>
<body>
	<h1>Таблица умножения</h1>
	<?= $tables ?>
	<p>Функция getTable() была вызвана <?= $count ?> раз(а)</p>
</body>
</html>