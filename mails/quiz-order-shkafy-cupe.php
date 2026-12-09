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
$email = isset( $_POST['email'] ) ? $_POST['email'] : '';

$answer1 = isset( $_SESSION['answer1'] ) ? $_SESSION['answer1'] : '';
$answer2_1 = isset( $_SESSION['answer2-1'] ) ? $_SESSION['answer2-1'] : '';
$answer2_2 = isset( $_SESSION['answer2-2'] ) ? $_SESSION['answer2-2'] : '';
$answer2_3 = isset( $_SESSION['answer2-3'] ) ? $_SESSION['answer2-3'] : '';
$answer2_4 = isset( $_SESSION['answer2-4'] ) ? $_SESSION['answer2-4'] : '';
$answer3 = isset( $_SESSION['answer3'] ) ? $_SESSION['answer3'] : '';
$answer4 = isset( $_SESSION['answer4'] ) ? $_SESSION['answer4'] : '';

$mail = "Имя клиента: ".$name."<br><br>";
$mail .= "Телефон клиента: ".$tel."<br><br>";
$mail .= "Email клиента: ".$email."<br><br>";
$mail .= "Тип шкафа: ".$answer1."<br><br>";
$mail .= "Длина: ".$answer2_1."<br><br>";
$mail .= "Ширина: ".$answer2_2."<br><br>";
$mail .= "Высота: ".$answer2_3."<br><br>";
$mail .= "Глубина: ".$answer2_4."<br><br>";
$mail .= "Количество дверей: ".$answer3."<br><br>";
$mail .= "Материал фасада: ".$answer4."<br><br>";

$mailTo = []; // Заполнить, если почта отличается от указанной в настройках темы (Внешний вид → Настроить → Контакты), например: ["mail@example.ru", "mail2@example.ru"]

mytheme_send_mail(
	"Заявка на расчет шкафа-купе с сайта 1001i1kuhnya.ru",
	$mail,
	[],
	$mailTo
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p>Спасибо, что Вы обратились именно к нам. Мы свяжемся с Вами в ближайшее время.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);
