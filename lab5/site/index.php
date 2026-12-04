<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require_once __DIR__ . '/inc/data.inc.php';

// Логика: приветствие по времени суток
$hour = getdate()['hours'];
if ($hour >= 6 && $hour < 12) {
	$welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
	$welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour <= 23) {
	$welcome = 'Добрый вечер';
} else {
	$welcome = 'Доброй ночи';
}

// Инициализация заголовков страницы
$title = 'Сайт нашей школы';
$header = "$welcome, Гость!";
$id = strtolower(strip_tags(trim($_GET['id'] ?? '')));
switch($id){
	case 'about':
		$title = 'О сайте';
		$header = 'О нашем сайте';
		break;
	case 'contact':
		$title = 'Контакты';
		$header = 'Обратная связь';
		break;
	case 'table':
		$title = 'Таблица умножения';
		$header = 'Таблица умножения';
		break;
	case 'calc':
		$title = 'Он-лайн калькулятор';
		$header = 'Калькулятор';
		break;
}

// Выбор файла контента
$contentFile = match($id){
	'about' => __DIR__ . '/about.php',
	'contact' => __DIR__ . '/contact.php',
	'table' => __DIR__ . '/table.php',
	'calc' => __DIR__ . '/calc.php',
	default => __DIR__ . '/inc/index.inc.php',
};

$menu = getMenu($leftMenu);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <?php include __DIR__ . '/inc/top.inc.php'; ?>
  </header>
  <section>
    <h1><?= $header ?></h1>
    <?php include $contentFile; ?>
  </section>
  <nav>
    <?php include __DIR__ . '/inc/menu.inc.php'; ?>
  </nav>
  <footer>
    <?php include __DIR__ . '/inc/bottom.inc.php'; ?>
  </footer>
</body>
</html>