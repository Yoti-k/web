<?php
declare(strict_types=1);
session_start();

$errors = [];
$success = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $captcha = strtoupper(trim((string)($_POST['captcha'] ?? '')));
    $expected = (string)($_SESSION['captcha_code'] ?? '');
    unset($_SESSION['captcha_code']);

    if ($name === '' || preg_match('/^.{2,}$/u', $name) !== 1) {
        $errors[] = 'Введите имя (не менее двух символов).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный адрес электронной почты.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Пароль должен содержать не менее 8 символов.';
    }
    if ($expected === '' || !hash_equals($expected, $captcha)) {
        $errors[] = 'Код с изображения введён неверно. Обновите CAPTCHA.';
    }

    if (!$errors) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $success = 'Регистрация успешно проверена. Пароль обработан функцией password_hash().';
        $name = '';
        $email = '';
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Регистрация — GD</title><link rel="stylesheet" href="css/reg-style.css"></head><body><main class="wrap"><a href="../index.html" class="back">← Все лабораторные</a><header><span>Лабораторная работа №7</span><h1>Форма регистрации</h1><p>Проверка данных и генерация CAPTCHA с помощью PHP GD.</p></header><?php if ($errors): ?><div class="alert error"><b>Не удалось выполнить регистрацию:</b><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?><?php if ($success !== ''): ?><div class="alert success"><?= h($success) ?></div><?php endif; ?><section class="panel"><form method="post" action=""><label>Имя<input name="name" value="<?= h($name) ?>" required minlength="2"></label><label>E-mail<input type="email" name="email" value="<?= h($email) ?>" required></label><label>Пароль<input type="password" name="password" required minlength="8" autocomplete="new-password"></label><div class="captcha-row"><img src="captcha.php" alt="Изображение CAPTCHA" id="captchaImage"><button type="button" class="refresh" onclick="document.getElementById('captchaImage').src='captcha.php?refresh='+Date.now()">Обновить</button></div><label>Введите символы с изображения<input name="captcha" required autocomplete="off"></label><button class="submit" type="submit">Зарегистрироваться</button></form></section><footer>Для генерации изображения используется расширение GD.</footer></main></body></html>