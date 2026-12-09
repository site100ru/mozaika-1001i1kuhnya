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
$name = $_POST['name'];
$tel = $_POST['tel'];

$answer1 = isset( $_SESSION['answer1'] ) ? $_SESSION['answer1'] : '';
$answer2_1 = isset( $_SESSION['answer2-1'] ) ? $_SESSION['answer2-1'] : '';
$answer2_2 = isset( $_SESSION['answer2-2'] ) ? $_SESSION['answer2-2'] : '';
$answer2_3 = isset( $_SESSION['answer2-3'] ) ? $_SESSION['answer2-3'] : '';
$answer3 = isset( $_SESSION['answer3'] ) ? $_SESSION['answer3'] : '';

$mail = "Имя клиента: ".$name."<br><br>";
$mail .= "Телефон клиента: ".$tel."<br><br>";
$mail .= "Тип кухни: ".$answer1."<br><br>";
$mail .= "Размер 1: ".$answer2_1."<br><br>";
$mail .= "Размер 2: ".$answer2_2."<br><br>";
$mail .= "Размер 3: ".$answer2_3."<br><br>";
$mail .= "Материал: ".$answer3."<br><br>";

$mailTo = []; // Заполнить, если почта отличается от указанной в настройках темы (Внешний вид → Настроить → Контакты), например: ["mail@example.ru", "mail2@example.ru"]

mytheme_send_mail(
	"Заявка на рассчет кухни.",
	$mail,
	[],
	$mailTo
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Спасибо за обращение в мебельный магазин «1001 и 1 кухня». В&#160;ближайшее время с Вами свяжется наш специалист.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);
