<?php
declare(strict_types=1);

// Логика: карта лабораторных работ и их скриптов
$labs = [
	'Лабораторная 1. Знакомство с PHP' => [
		'lab1/phpinfo.php', 'lab1/vars.php', 'lab1/if.php',
		'lab1/switch.php', 'lab1/array.php', 'lab1/constant.php',
	],
	'Лабораторная 2. Циклы и пользовательские функции' => [
		'lab2/for.php', 'lab2/while.php', 'lab2/table.php', 'lab2/menu.php',
		'lab2/functions.php', 'lab2/gettable.php', 'lab2/getmenu.php',
	],
	'Лабораторная 3. Встроенные функции' => [
		'lab3/strings.php', 'lab3/date.php', 'lab3/constants.php',
		'lab3/functions.php', 'lab3/site/index.php',
	],
	'Лабораторная 4. Обработка форм' => [
		'lab4/calculator.php', 'lab4/site/index.php',
	],
	'Лабораторная 5. Работа с файлами. Загрузка файлов на сервер' => [
		'lab5/file.php', 'lab5/upload.php', 'lab5/upload/index.php', 'lab5/site/index.php',
	],
];

$linksHtml = '';
foreach ($labs as $title => $scripts) {
	$linksHtml .= '<section><h2>' . htmlspecialchars($title) . '</h2><ul>' . PHP_EOL;
	foreach ($scripts as $href) {
		$linksHtml .= '<li><a href="' . htmlspecialchars($href) . '">' . htmlspecialchars(basename($href)) . '</a></li>' . PHP_EOL;
	}
	$linksHtml .= '</ul></section>' . PHP_EOL;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Лабораторные работы по PHP</title>
	<style>
		body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
		section { margin-bottom: 24px; }
		ul { line-height: 1.8; }
	</style>
</head>
<body>
	<h1>Лабораторные работы по PHP</h1>
	<?= $linksHtml ?>
</body>
</html>
