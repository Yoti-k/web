<?php
declare(strict_types=1);
require_once __DIR__ . '/factory/Models/User.php';
require_once __DIR__ . '/factory/Models/UserFactory.php';
require_once __DIR__ . '/factory/Models/StandardUserFactory.php';

use Lab2\Factory\Models\StandardUserFactory;

$factory = new StandardUserFactory();
$users = [
    $factory->create('Анна Морозова', 'anna@example.test'),
    $factory->create('Павел Орлов', 'pavel@example.test'),
    $factory->create('Ирина Белова', 'irina@example.test'),
    $factory->create('Денис Крылов', 'denis@example.test'),
    $factory->create('Администратор', 'admin@example.test', 'Администратор'),
];
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Factory Method — лабораторная №2</title><link rel="stylesheet" href="../lab1/css/lab1.css"></head><body><main class="page"><a class="back-link" href="../index.html">← Все лабораторные</a><header class="page-header"><p class="eyebrow">Лабораторная работа №2</p><h1>Паттерн Factory Method</h1><p>Фабрика централизует создание объектов User.</p></header><section class="section"><h2>Пять созданных пользователей</h2><div class="users-grid"><?php foreach ($users as $user): ?><article class="user-card"><span class="user-role"><?= htmlspecialchars($user->role, ENT_QUOTES, 'UTF-8') ?></span><h2><?= htmlspecialchars($user->name, ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') ?></p></article><?php endforeach; ?></div></section></main></body></html>