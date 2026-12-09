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
if (!captcha_phone_is_valid(isset($_POST["phone"]) ? $_POST["phone"] : null)) {
	$_SESSION["win"] = 1;
	$_SESSION["recaptcha"] = '<p class="text-light">Ошибка! Введите телефон полностью.</p>';
	header("Location: " . $back);
	exit;
}

$win = "true";
$answer1 = isset( $_POST['answer1'] ) ? $_POST['answer1'] : '';
$answer2 = isset( $_POST['answer2'] ) ? $_POST['answer2'] : '';
$answer3_1 = isset( $_POST['answer3-1'] ) ? $_POST['answer3-1'] : '';
$answer3_2 = isset( $_POST['answer3-2'] ) ? $_POST['answer3-2'] : '';
$answer3_3 = isset( $_POST['answer3-3'] ) ? $_POST['answer3-3'] : '';
$answer3_4 = isset( $_POST['answer3-4'] ) ? $_POST['answer3-4'] : '';
$answer4 = isset( $_POST['answer4'] ) ? $_POST['answer4'] : '';
$answer5 = isset( $_POST['answer5'] ) ? $_POST['answer5'] : '';
$answer6 = isset( $_POST['answer6'] ) ? $_POST['answer6'] : '';
$name = $_POST['name'];
$phone = $_POST['phone'];

$email_body = "
	Имя: " . $name ."<br><br>
	Телефон: " . $phone ."<br><br>
	Тип мебели: " . $answer1 ."<br><br>
	Планировка: " . $answer2 ."<br><br>
	Размер 1: " . $answer3_1 ."<br><br>
	Размер 2: " . $answer3_2 ."<br><br>
	Размер 3: " . $answer3_3 ."<br><br>
	Размер островка: " . $answer3_4 ."<br><br>
	Стиль: " . $answer4 ."<br><br>
	Материал фасада: " . $answer5 ."<br><br>
	Желаемый подарок: " . $answer6;

$mailTo = ["vasilyev-r@mail.ru", "vasilyev-r@yandex.ru", "1001_1@bk.ru", "info@1001i1kuhnya.ru"];

mytheme_send_mail(
	"Заявка на расчет стоимости кухни с сайта 1001i1kuhnya.ru",
	$email_body,
	[],
	$mailTo
);

$_SESSION['win'] = 1;
$_SESSION['recaptcha'] = '<p class="text-light">Спасибо за обращение в мебельный магазин «10011 и 1 кухня». Мы ответим Вам в&#160;ближайшее время.</p>';
header("Location: ".$_SERVER['HTTP_REFERER']);
