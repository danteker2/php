<?php
declare(strict_types=1);

/**
 * Возвращает навигационное меню в виде HTML-списка.
 *
 * @param array $menu Массив со структурой меню: элементы с ключами 'link' и 'href'
 * @param bool $vertical true - вертикальное меню, false - горизонтальное
 * @return string HTML-код меню
 */
function getMenu(array $menu, bool $vertical = true): string
{
	$class = $vertical ? 'menu' : 'menu horizontal';

	$html = "<ul class='$class'>" . PHP_EOL;
	foreach ($menu as $item) {
		$html .= "\t<li><a href='{$item['href']}'>{$item['link']}</a></li>" . PHP_EOL;
	}
	$html .= '</ul>';

	return $html;
}

// Логика
$leftMenu = [
	['link' => 'Домой', 'href' => 'index.php'],
	['link' => 'О нас', 'href' => 'about.php'],
	['link' => 'Контакты', 'href' => 'contact.php'],
	['link' => 'Таблица умножения', 'href' => 'table.php'],
	['link' => 'Калькулятор', 'href' => 'calc.php'],
];

$verticalMenu = getMenu($leftMenu);
$horizontalMenu = getMenu($leftMenu, false);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Меню</title>
	<style>
		.menu { list-style-type: none; margin: 0; padding: 0; }
		.horizontal li { display: inline; padding: 5px; }
	</style>
</head>
<body>
	<h1>Меню</h1>
	<h2>Вертикальное меню</h2>
	<nav><?= $verticalMenu ?></nav>
	<h2>Горизонтальное меню</h2>
	<nav><?= $horizontalMenu ?></nav>
</body>
</html>