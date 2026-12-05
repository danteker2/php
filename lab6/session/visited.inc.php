<?php
declare(strict_types=1);

// ЗАДАНИЕ 2: формируем список посещённых страниц из сессии
$visitedHtml = '';
if (!empty($_SESSION['visited'])) {
	$visitedHtml = '<ol>' . PHP_EOL;
	foreach ($_SESSION['visited'] as $page) {
		$visitedHtml .= '<li>' . htmlspecialchars($page) . '</li>' . PHP_EOL;
	}
	$visitedHtml .= '</ol>' . PHP_EOL;
}
?>
<h2>Список посещённых страниц</h2>
<?= $visitedHtml ?>