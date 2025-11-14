<?php


function debug($array, $param = NULL)
{
	echo '<div class="debug_block" style="position: fixed;left: 0px;bottom: 0px;font-size:12px;background:#000;color:#fff;font-weight:100;height: 80vh;width: 50%;overflow: auto;z-index: 40000;padding:20px;text-align:left;"><pre style="color:#fff">';
	print_r($array);
	echo '</pre></div>';
	if ($param != NULL) {
		exit;
	}
}
if ($_POST["phone"]) {

	$name = $_POST["name"];
	$tel = $_POST["phone"];
	$theme = $_POST["theme"];
	$url = $_POST["url"];
	$emailLine = '';
	if (isset($_POST["email"])) {
		$email = $_POST["email"];
		$emailLine = '<li style="width: 100%; padding: 0px 0px; border-bottom:1px solid #eee;"><span>Электронная почта:</span> <b style="float: right;">' . $email . '</b></li>';
	}

	date_default_timezone_set('Europe/Saratov');
	$dateTime = date("m.d.Y [H:i]");

	/*ЕСЛИ ВСЕ ПОЛЯ ЗАПОЛНЕНЫ НАЧИНАЕМ СОБИРАТЬ ДАННЫЕ ДЛЯ ОТПРАВКИ*/
	// $to = "nastyazakurdaeva@mail.ru"; 
	$to = "support@agatech.ru"; /* Адрес, куда отправляем письма*/
	$subject = "Заявка на сайте от " . $dateTime; /*Тема письма*/
	$headers = "MIME-Version: 1.0\r\n";
	$headers .= "Content-type: text/html; charset=utf-8\r\n";
	$headers .= "From: <mailer@agatech.ru>\r\n";/*ОТ КОГО*/


	/*ВО ВНУТРЬ ПЕРЕМЕННОЙ $message ЗАПИСЫВАЕМ ДАННЫЕ ИЗ ПОЛЕЙ */

	$message = '

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body style="text-align: center; font-family: arial;">





<div style="width:100%; background: #eee; padding:30px; display: inline-block;">
<div  style="width:600px; background: #eee; padding:0px; display: inline-block;">

<div style="text-align: center; background-color: #fff;padding: 30px;border-radius: 3px;color: #fff;line-height: 24px; margin: 0px 0px 0px 0px;">
<h2 style="margin-top: 10px; color:#000">Заявка на сайте <span style="color: #104f95;text-shadow: 1px 1px 0px #000000a8;">МАГМА СИМБИРСК</span></h2>

<table style=" margin-top: 20px; text-align: left; width: 100%;">
<tr>
<td style="width: 100%; color: #000;">
<ul style="list-style-type: none; margin: 0px;padding: 0px; font-size: 12px;">
<li style="width: 100%; padding: 0px 0px; border-bottom:1px solid #eee;"><span>Дата:</span> <b style="float: right;">' . $dateTime . '</b></li>
<li style="width: 100%; padding: 0px 0px; border-bottom:1px solid #eee;"><span>Имя:</span> <b style="float: right;">' . $name . '</b></li>
<li style="width: 100%; padding: 0px 0px; border-bottom:1px solid #eee;"><span>Телефон:</span> <b style="float: right;">' . $tel . '</b></li>
' . $emailLine . '
<li style="width: 100%; padding: 0px 0px; border-bottom:1px solid #eee;"><span>Тема запроса:</span> <b style="float: right;">' . $theme . '</b></li>
</ul>
</td>
</tr>
</table>

</div>



<table style="text-align: center; font-size: 10px; width: 100%; padding: 10px 0px;">
<tr>
<td>Техподдержка </td>
<td>ООО "Агатеч Корпорейшн"</td>
<td>+7 (927) 2<b>70-53-30</b></td>
<td>support@agatech.ru</td>
<td><a style="" href="https://agatech.ru/">www.agatech.ru</a></td>
</tr>
</table>




</div>
</div>



</body>
</html>


';

	include("mailer.php");
	$send = smtpmail("shusharin@magmasimbirsk.ru", $subject, $message, $headers);
	$send = smtpmail($to, $subject, $message, $headers);
	echo 'Успешно';
}
// <li style="width: 100%; padding: 0px 0px; border-bottom:1px solid #eee;"><span>URL страницы:</span> <b style="float: right;">' . $url . '</b></li>

?>