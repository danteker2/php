<?php
declare(strict_types=1);

// Логика
$total = 0;
$functionsHtml = '';
$extensions = get_loaded_extensions();

foreach ($extensions as $extension) {
	$functions = get_extension_funcs($extension) ?: [];
	$functionsHtml .= '<h2>' . htmlspecialchars($extension) . ' (' . count($functions) . ')</h2>' . PHP_EOL;
	$functionsHtml .= '<ul>' . PHP_EOL;
	foreach ($functions as $function) {
		$functionsHtml .= '<li>' . htmlspecialchars($function) . '</li>' . PHP_EOL;
		$total++;
	}
	$functionsHtml .= '</ul>' . PHP_EOL;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функции загруженных модулей PHP</title>
</head>
<body>
	<h1>Функции загруженных модулей PHP</h1>
	<?= $functionsHtml ?>
	<p><strong>Общее количество функций: <?= $total ?></strong></p>
</body>
</html>