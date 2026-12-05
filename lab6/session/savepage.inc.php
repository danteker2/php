<?php
declare(strict_types=1);

// ЗАДАНИЕ 1: сохраняем путь текущей страницы в сессии (массив)
if (!isset($_SESSION['visited'])) {
	$_SESSION['visited'] = [];
}
$_SESSION['visited'][] = $_SERVER['SCRIPT_NAME'];