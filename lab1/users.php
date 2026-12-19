<?php
declare(strict_types=1);

use MyProject\Classes\User;
use MyProject\Classes\SuperUser;

spl_autoload_register(static function (string $class): void {
    $prefix = 'MyProject\\Classes\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/MyProject/Classes/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

$users = [
    new User('Алексей Смирнов', 'alex_s', 'secret-1'),
    new User('Мария Кузнецова', 'maria_k', 'secret-2'),
    new User('Иван Петров', 'ivan_p', 'secret-3'),
];
$admin = new SuperUser('Екатерина Волкова', 'admin_kv', 'secret-4', 'Администратор');

?><!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Лабораторная №1 — классы и интерфейсы</title>
    <link rel="stylesheet" href="css/lab1.css">
</head>
<body>
<main class="page">
    <a class="back-link" href="../index.html">← Все лабораторные</a>
    <header class="page-header">
        <p class="eyebrow">Лабораторная работа №1</p>
        <h1>Классы и интерфейсы</h1>
        <p>Демонстрация классов, наследования, абстрактного класса, интерфейса и автозагрузки.</p>
    </header>

    <section class="section">
        <h2>Пользователи</h2>
        <div class="users-grid">
            <?php foreach ($users as $user): ?>
                <?= $user->showInfo() ?>
            <?php endforeach; ?>
            <?= $admin->showInfo() ?>
        </div>
    </section>

    <section class="section">
        <h2>Данные из интерфейса SuperUserInterface</h2>
        <pre><?= htmlspecialchars(print_r($admin->getInfo(), true), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre>
    </section>

    <section class="section stats">
        <h2>Статистика объектов</h2>
        <div class="stats-grid">
            <div><strong><?= User::$userCount ?></strong><span>обычных пользователей</span></div>
            <div><strong><?= SuperUser::$superUserCount ?></strong><span>суперпользователей</span></div>
        </div>
    </section>

    <section class="section explanation">
        <h2>Что демонстрирует работа</h2>
        <ul>
            <li><b>AbstractUser</b> задаёт общий абстрактный метод отображения информации.</li>
            <li><b>User</b> наследуется от абстрактного класса и хранит пароль в закрытом свойстве.</li>
            <li><b>SuperUser</b> расширяет User и реализует интерфейс SuperUserInterface.</li>
            <li><b>spl_autoload_register()</b> автоматически подключает классы по пространству имён.</li>
            <li>Статические счётчики отдельно учитывают обычных пользователей и суперпользователей.</li>
        </ul>
    </section>
    <footer><a href="uml.html">Посмотреть UML-диаграмму классов →</a></footer>
</main>
</body>
</html>
