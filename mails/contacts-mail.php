<?php

session_start();

require_once explode( 'wp-content', __FILE__ )[0] . 'wp-load.php'; // Путь в корневую папку и к файлу wp-load.php

// Капча
require_once __DIR__ . "/../captcha/captcha-check.php";

// куда вернуть посетителя — на страницу, откуда пришла форма
$back = !empty($_SERVER["HTTP_REFERER"]) ? $_SERVER["HTTP_REFERER"] : "/";

// Капча
if (!captcha_is_valid(isset($_POST["captcha"]) ? $_POST["captcha"] : null)) {
	$_SESSION["win"] = 1;
	$_SESSION["recaptcha"] = '<p class="text-light">Ошибка! Неверный ответ на пример.</p>';
	header("Location: " . $back);
	exit;
}

// Телефон
if (!captcha_phone_is_valid(isset($_POST["tel"]) ? $_POST["tel"] : null)) {
	$_SESSION["win"] = 1;
	$_SESSION["recaptcha"] = '<p class="text-light">Ошибка! Введите телефон полностью.</p>';
	header("Location: " . $back);
	exit;
}

$win = "true";
$tel = $_POST['tel'];
$name = $_POST['name'];
$email = isset( $_POST['email'] ) ? $_POST['email'] : '';
$mes = isset( $_POST['mes'] ) ? $_POST['mes'] : '';

$message = "<p>Здравствуйте!</p>";
$message .= "<p>На сайте мебельного магазина «1001 и 1 кухня» (1001i1kuhnya.ru) посетитель заполнил форму обратной связи в разделе «Контакты». Ниже приведены данные, которые он указал.</p>";
$message .= "<p><strong>Имя:</strong> " . esc_html( $name ) . "<br>";
$message .= "<strong>Телефон:</strong> " . esc_html( $tel ) . "<br>";
$message .= "<strong>Email:</strong> " . esc_html( $email ) . "</p>";
$message .= "<p><strong>Сообщение:</strong><br>" . nl2br( esc_html( $mes ) ) . "</p>";
$message .= "<p>—<br>Это письмо отправлено автоматически с сайта 1001i1kuhnya.ru. Отвечать на адрес отправителя не нужно.</p>";

$mailTo = ["sidorov-vv3@mail.ru", "vasilyev-r@mail.ru"]; // ВРЕМЕННО для проверки

$sent = mytheme_send_mail(
	"Сообщение с сайта 1001i1kuhnya.ru",
	$message,
	[],
	$mailTo
);

$_SESSION['win'] = 1;
if ( $sent ) {
	$_SESSION['recaptcha'] = '<p class="text-light">Спасибо, что Вы обратились именно к нам. Мы свяжемся с Вами в ближайшее время.</p>';
} else {
	// ВРЕМЕННО для проверки: показываем текст ошибки SMTP
	$_SESSION['recaptcha'] = '<p class="text-light">ОШИБКА ОТПРАВКИ: ' . esc_html( isset( $GLOBALS['mytheme_mail_error'] ) ? $GLOBALS['mytheme_mail_error'] : '' ) . '</p>';
}
header("Location: ".$_SERVER['HTTP_REFERER']);
