<?php
declare(strict_types=1);

// Логика: нечётные числа от 1 до 50
$numbers = '';
for ($i = 1; $i <= 50; $i += 2) {
	$numbers .= $i . '<br>' . PHP_EOL;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Цикл for</title>
</head>
<body>
	<h1>Цикл for</h1>
	<?= $numbers ?>
</body>
</html>