<?php
session_start();

$result = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userAnswer = trim($_POST["captcha"] ?? "");
    $correctAnswer = $_SESSION["captcha"] ?? "";

    if ($correctAnswer !== "" && strtolower($userAnswer) === strtolower($correctAnswer)) {
        $result = "Правильно";
    } else {
        $result = "Неправильно";
    }

    unset($_SESSION["captcha"]);
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .registration {
            width: 300px;
            margin: 80px auto;
            padding: 20px;
            background: white;
        }

        h1 {
            text-align: center;
        }

        input {
            padding: 5px;
            margin: 5px 0;
        }

        button {
            padding: 5px 15px;
            cursor: pointer;
        }

        .result {
            margin-top: 20px;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="registration">
    <h1>Регистрация</h1>

    <form method="POST">
        <img src="captcha.php" alt="CAPTCHA">

        <br>

        <label>Введите строку</label>
        <input type="text" name="captcha" required>

        <br>

        <button type="submit">ОК</button>
    </form>

    <div class="result">
        <?php echo htmlspecialchars($result); ?>
    </div>
</div>

</body>
</html>