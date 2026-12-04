<?php
declare(strict_types=1);

// Логика: структура меню и его HTML
$leftMenu = [
	['link' => 'Домой', 'href' => 'index.php'],
	['link' => 'О нас', 'href' => 'about.php'],
	['link' => 'Контакты', 'href' => 'contact.php'],
	['link' => 'Таблица умножения', 'href' => 'table.php'],
	['link' => 'Калькулятор', 'href' => 'calc.php'],
];

$menu = '<ul class="menu">' . PHP_EOL;
foreach ($leftMenu as $item) {
	$menu .= "\t<li><a href='{$item['href']}'>{$item['link']}</a></li>" . PHP_EOL;
}
$menu .= '</ul>';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Меню</title>
	<style>
		.menu { list-style-type: none; margin: 0; padding: 0; }
	</style>
</head>
<body>
	<h1>Меню</h1>
	<nav>
		<?= $menu ?>
	</nav>
</body>
</html>