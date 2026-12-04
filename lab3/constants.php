<?php
declare(strict_types=1);

/**
 * Возвращает строковое представление значения константы для вывода в HTML.
 *
 * @param mixed $value Значение константы
 * @return string Экранированное строковое представление значения
 */
function formatValue(mixed $value): string
{
	if (is_string($value)) {
		return htmlspecialchars($value);
	}
	if (is_scalar($value) || $value === null) {
		return htmlspecialchars(var_export($value, true));
	}
	return '<pre>' . htmlspecialchars(var_export($value, true)) . '</pre>';
}

// Логика
$constants = get_defined_constants(true);
$total = 0;
$constantsHtml = '';

foreach ($constants as $category => $list) {
	$constantsHtml .= '<h2>' . htmlspecialchars($category) . ' (' . count($list) . ')</h2>' . PHP_EOL;
	$constantsHtml .= '<table>' . PHP_EOL;
	$constantsHtml .= '<tr><th>Имя константы</th><th>Значение</th></tr>' . PHP_EOL;
	foreach ($list as $name => $value) {
		$constantsHtml .= '<tr><td>' . htmlspecialchars($name) . '</td><td>' . formatValue($value) . '</td></tr>' . PHP_EOL;
		$total++;
	}
	$constantsHtml .= '</table>' . PHP_EOL;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Константы PHP</title>
	<style>
		table { border-collapse: collapse; margin-bottom: 20px; }
		th, td { border: 1px solid #999; padding: 4px 10px; text-align: left; }
		th { background-color: #eee; }
	</style>
</head>
<body>
	<h1>Все определённые константы PHP</h1>
	<?= $constantsHtml ?>
	<p>Всего констант: <?= $total ?></p>
</body>
</html>