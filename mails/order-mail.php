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
if ( isset( $_POST['form-name'] ) ) {
	$theme = $_POST['form-name'];
} else {
	$theme = 'Заявка с сайта 1001i1kuhnya.ru';
}
$name = $_POST['name'];
$tel = $_POST['tel'];

$message = "
	Имя: " . $name . "<br><br>
	Телефон: " . $tel . "<br><br>
";

$mailTo = ["sidorov-vv3@mail.ru", "vasilyev-r@mail.ru"]; // ВРЕМЕННО для проверки

mytheme_send_mail(
	$theme,
	$message,
	[],
	$mailTo
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Спасибо, что обратились в мебельный магазин «1001 и 1 кухня». Мы свяжемся с Вами в ближайшее время.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);
