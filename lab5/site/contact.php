<?php
declare(strict_types=1);

// Логика: отправка e-mail
$sendResult = '';
$subject = '';
$body = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$subject = trim(strip_tags($_POST['subject'] ?? ''));
	$body = trim(strip_tags($_POST['body'] ?? ''));

	if ($subject !== '' && $body !== '') {
		$to = 'nikita.efimov2004@yandex.ru';
		$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
		$headers = "From: admin@center.ogu\r\n"
			. "MIME-Version: 1.0\r\n"
			. "Content-Type: text/plain; charset=utf-8\r\n";

		$sendResult = mail($to, $encodedSubject, $body, $headers)
			? '<p>Письмо успешно отправлено!</p>'
			: '<p>Не удалось отправить письмо. Проверьте настройки почтового сервера.</p>';
	} else {
		$sendResult = '<p>Заполните тему и содержание письма!</p>';
	}
}
?>
<h2>Адрес</h2>
<address>123456 Москва, Малый Американский переулок 21</address>
<h2>Задайте вопрос</h2>
<?= $sendResult ?>
<form method="post" action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
  <label>Тема письма: </label><br>
  <input name="subject" type="text" size="50" maxlength="100" value="<?= htmlspecialchars($subject) ?>" required><br>
  <label>Содержание: </label><br>
  <textarea name="body" cols="50" rows="10" maxlength="2000" required><?= htmlspecialchars($body) ?></textarea><br><br>
  <input type="submit" value="Отправить">
</form>
