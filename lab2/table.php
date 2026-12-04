<?php
declare(strict_types=1);

// Логика: таблица умножения
$cols = 7;
$rows = 5;

$table = '<table>' . PHP_EOL;
for ($i = 1; $i <= $rows; $i++) {
	$table .= "\t<tr>" . PHP_EOL;
	for ($j = 1; $j <= $cols; $j++) {
		if ($i === 1 || $j === 1) {
			$table .= "\t\t<th>" . ($i * $j) . '</th>' . PHP_EOL;
		} else {
			$table .= "\t\t<td>" . ($i * $j) . '</td>' . PHP_EOL;
		}
	}
	$table .= "\t</tr>" . PHP_EOL;
}
$table .= '</table>';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Таблица умножения</title>
	<style>
		table { border: 2px solid black; border-collapse: collapse; }
		th, td { padding: 10px; border: 1px solid black; }
		th { background-color: yellow; text-align: center; }
	</style>
</head>
<body>
	<h1>Таблица умножения</h1>
	<?= $table ?>
</body>
</html>