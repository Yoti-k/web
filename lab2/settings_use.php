<?php
declare(strict_types=1);
require_once __DIR__ . '/singleton/Settings.php';

use Lab2\Singleton\Settings;

$first = Settings::getInstance();
$first->set('max_connections', 120);
$first->set('database_name', 'student_portal');
$second = Settings::getInstance();
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Singleton — лабораторная №2</title><link rel="stylesheet" href="../lab1/css/lab1.css"></head><body><main class="page"><a class="back-link" href="../index.html">← Все лабораторные</a><header class="page-header"><p class="eyebrow">Лабораторная работа №2</p><h1>Паттерн Singleton</h1><p>Класс настроек гарантирует существование единственного экземпляра.</p></header><section class="section"><h2>Проверка экземпляров</h2><p>Первый и второй вызовы getInstance() возвращают один объект: <b><?= $first === $second ? 'да' : 'нет' ?></b>.</p><pre><?= htmlspecialchars(print_r($second->all(), true), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre></section></main></body></html>