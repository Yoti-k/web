<?php
declare(strict_types=1);
require_once __DIR__ . '/NewsDB.class.php';

$db = new NewsDB();
$db->createRss();
$message = '';
if (isset($_GET['delete'])) {
    $id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT);
    if ($id && $db->deleteNews($id)) {
        $message = 'Новость удалена.';
    } else {
        $message = 'Не удалось удалить новость.';
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = (string)($_POST['title'] ?? '');
    $category = (string)($_POST['category'] ?? '');
    $description = (string)($_POST['description'] ?? '');
    $message = $db->saveNews($title, $category, $description) ? 'Новость успешно добавлена.' : 'Проверьте заполнение формы.';
}
$categories = $db->getCategories();
$news = $db->getNews();
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Новости — XML RSS</title><link rel="stylesheet" href="css/news.css"></head><body><main class="wrap"><a href="../index.html" class="back">← Все лабораторные</a><header><span>Лабораторная работа №5</span><h1>Новостная лента</h1><p>Хранение записей в SQLite3 через объектно-ориентированный класс NewsDB.</p></header><?php if ($message !== ''): ?><div class="notice"><?= e($message) ?></div><?php endif; ?><section class="panel"><h2>Добавить новость</h2><form method="post"><label>Заголовок<input name="title" maxlength="160" required></label><label>Категория<select name="category" required><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id'] ?>"><?= e($category['name']) ?></option><?php endforeach; ?></select></label><label>Текст новости<textarea name="description" rows="4" required></textarea></label><button type="submit">Добавить новость</button></form></section><section class="panel"><h2>RSS-лента</h2><p>XML-файл автоматически обновляется на основе записей в базе данных.</p><a href="rss.xml">Открыть rss.xml →</a></section><section class="news-list"><h2>Последние новости</h2><?php foreach ($news as $item): ?><article class="news-card"><div class="meta"><?= e($item['category']) ?> · <?= e($item['created_at']) ?></div><h3><?= e($item['title']) ?></h3><p><?= nl2br(e($item['description'])) ?></p><a class="delete" href="?delete=<?= (int)$item['id'] ?>" onclick="return confirm('Удалить эту новость?')">Удалить</a></article><?php endforeach; ?><?php if (!$news): ?><p>Новостей пока нет.</p><?php endif; ?></section><footer><a href="uml.html">Диаграмма классов</a></footer></main></body></html>