<?php
session_start();

// Генерируем случайную строку
$characters = "23456789abcdefghjkmnpqrstuvwxyz";
$captchaText = "";

for ($i = 0; $i < 5; $i++) {
    $captchaText .= $characters[random_int(0, strlen($characters) - 1)];
}

// Сохраняем строку в сессии
$_SESSION["captcha"] = $captchaText;

// Загружаем фоновое изображение
$image = imagecreatefromjpeg("noise.jpg");

$width = imagesx($image);
$height = imagesy($image);

// Выбираем цвет текста
$textColor = imagecolorallocate($image, 20, 20, 20);

// Шрифт
$font = "C:/Windows/Fonts/arial.ttf";

// Размещаем символы на изображении
$fontSize = 30;
$startX = 15;

for ($i = 0; $i < strlen($captchaText); $i++) {
    imagettftext(
        $image,
        $fontSize,
        random_int(-10, 10),
        $startX + ($i * 40),
        40,
        $textColor,
        $font,
        $captchaText[$i]
    );
}

// Отправляем изображение браузеру
header("Content-Type: image/jpeg");
imagejpeg($image);

imagedestroy($image);
?>