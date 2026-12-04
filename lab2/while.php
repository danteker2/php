<?php
declare(strict_types=1);

// Логика: строка 'ПРИВЕТ' в столбик
$var = 'ПРИВЕТ';
$letters = '';
$i = 0;
while ($i < mb_strlen($var)) {
	$letters .= mb_substr($var, $i, 1) . '<br>' . PHP_EOL;
	$i++;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Цикл while</title>
</head>
<body>
	<h1>Цикл while</h1>
	<?= $letters ?>
</body>
</html>