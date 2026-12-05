<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

/**
 * Автозагрузчик классов из каталога src/Classes.
 *
 * @param string $class Полное имя класса (например App\Classes\User)
 * @return void
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\Classes\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/Classes/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

// Логика: создаём объекты через конструктор
$user1 = new User('Иван Иванов', 'ivan', 'qwerty123');
$user2 = new User('Пётр Петров', 'petr', 'secret456');
$user3 = new User('Мария Смирнова', 'maria', 'pass789');
$user = new SuperUser('Никита Ефимов', 'nikita', 'adminpass', 'admin');

// Перехватываем вывод showInfo() в буфер, чтобы он оказался внутри <body>
ob_start();
$user1->showInfo();
$user2->showInfo();
$user3->showInfo();
$user->showInfo();
$infoHtml = ob_get_clean();

// Явно удаляем объекты: деструкторы срабатывают здесь, их вывод тоже попадает в буфер
ob_start();
unset($user1, $user2, $user3, $user);
$destroyHtml = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Пользователи</title>
</head>
<body>
	<h1>Пользователи</h1>
	<?= $infoHtml ?>
	<h2>Удаление пользователей</h2>
	<?= $destroyHtml ?>
</body>
</html>