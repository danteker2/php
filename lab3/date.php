<?php
declare(strict_types=1);

/**
 * Вычисляет интервал между двумя метками времени.
 *
 * @param int $from Начальная метка времени
 * @param int $to Конечная метка времени
 * @return array{days: int, hours: int, minutes: int, seconds: int} Остаток в днях, часах, минутах и секундах
 */
function timeLeft(int $from, int $to): array
{
	$diff = max(0, $to - $from);
	return [
		'days' => intdiv($diff, 86400),
		'hours' => intdiv($diff % 86400, 3600),
		'minutes' => intdiv($diff % 3600, 60),
		'seconds' => $diff % 60,
	];
}

// Логика
$now = time();
// Укажите свою дату рождения: mktime(часы, минуты, секунды, месяц, день, год)
$birthday = mktime(0, 0, 0, 6, 15, 2004);
$hour = getdate($now)['hours'];

if ($hour >= 6 && $hour < 12) {
	$welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
	$welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour <= 23) {
	$welcome = 'Добрый вечер';
} else {
	$welcome = 'Доброй ночи';
}

setlocale(LC_ALL, 'ru_RU.UTF-8');

$formatter = datefmt_create(
	'ru_RU',
	IntlDateFormatter::FULL,
	IntlDateFormatter::FULL,
	null,
	IntlDateFormatter::GREGORIAN,
	"Сегодня d MMMM y года, EEEE HH:mm:ss"
);
$dateString = datefmt_format($formatter, $now);

$today = getdate($now);
$birth = getdate($birthday);
$nextBirthday = mktime(0, 0, 0, $birth['mon'], $birth['mday'], $today['year']);
if ($nextBirthday <= $now) {
	$nextBirthday = mktime(0, 0, 0, $birth['mon'], $birth['mday'], $today['year'] + 1);
}
$left = timeLeft($now, $nextBirthday);
$leftMessage = "До моего дня рождения осталось {$left['days']} дней, {$left['hours']} часов, {$left['minutes']} минут, {$left['seconds']} секунд";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Использование функций даты и времени</title>
</head>
<body>
	<h1>Использование функций даты и времени</h1>
	<p><?= $welcome ?></p>
	<p><?= $dateString ?></p>
	<p><?= $leftMessage ?></p>
</body>
</html>