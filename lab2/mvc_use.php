<?php
declare(strict_types=1);
require_once __DIR__ . '/mvc/Models/User.php';
require_once __DIR__ . '/mvc/Models/Users.php';
require_once __DIR__ . '/mvc/Views/MarkdownView.php';

use Lab2\Mvc\Models\Users;
use Lab2\Mvc\Views\MarkdownView;

$users = (new Users())->all();
$markdown = (new MarkdownView())->render($users);
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>MVC — лабораторная №2</title><link rel="stylesheet" href="../lab1/css/lab1.css"></head><body><main class="page"><a class="back-link" href="../index.html">← Все лабораторные</a><header class="page-header"><p class="eyebrow">Лабораторная работа №2</p><h1>MVC и Markdown</h1><p>Модель возвращает данные, представление формирует Markdown-разметку.</p></header><section class="section"><h2>Результат MarkdownView</h2><pre><?= htmlspecialchars($markdown, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre></section></main></body></html>