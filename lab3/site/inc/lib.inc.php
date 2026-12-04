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