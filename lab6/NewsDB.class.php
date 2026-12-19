<?php
declare(strict_types=1);
require_once __DIR__ . '/INewsDB.class.php';

/** Хранилище новостей на PDO с драйвером SQLite. */
final class NewsDB implements INewsDB, IteratorAggregate
{
    public const DB_NAME = 'news.db';
    public const RSS_TITLE = 'Новостная лента учебного проекта';
    public const RSS_LINK = 'https://yoti1.xsph.ru/lab6/news.php';
    private PDO $_db;

    public function __construct(string $file = __DIR__ . '/data/news.db')
    {
        $directory = dirname($file);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Не удалось создать каталог базы данных.');
        }
        $this->_db = new PDO('sqlite:' . $file, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $this->_db->exec('PRAGMA foreign_keys = ON');
        $this->initialize();
    }

    private function initialize(): void
    {
        $this->_db->exec('CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE
        )');
        $this->_db->exec('CREATE TABLE IF NOT EXISTS msgs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            category_id INTEGER NOT NULL,
            description TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(category_id) REFERENCES categories(id)
        )');
        if ((int)$this->_db->query('SELECT COUNT(*) FROM categories')->fetchColumn() === 0) {
            $insert = $this->_db->prepare('INSERT INTO categories(name) VALUES (:name)');
            $categories = file(__DIR__ . '/news.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            if ($categories === []) {
                $categories = ['Новости университета', 'Технологии', 'События', 'Объявления'];
            }
            foreach (array_unique(array_map('trim', $categories)) as $name) {
                $insert->execute([':name' => $name]);
            }
        }
        if ((int)$this->_db->query('SELECT COUNT(*) FROM msgs')->fetchColumn() === 0) {
            $categoryId = (int)$this->_db->query('SELECT id FROM categories ORDER BY id LIMIT 1')->fetchColumn();
            $stmt = $this->_db->prepare('INSERT INTO msgs(title, category_id, description) VALUES (:title, :category, :description)');
            $stmt->execute([
                ':title' => 'Первая запись в базе PDO',
                ':category' => $categoryId,
                ':description' => 'Эта новость добавлена автоматически при первом запуске лабораторной работы.',
            ]);
        }
    }

    public function getCategories(): array
    {
        return $this->_db->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->getCategories());
    }


    /** Формирует RSS 2.0 из записей, полученных через PDO. */
    public function createRss(): bool
    {
        if (!class_exists(DOMDocument::class)) {
            throw new RuntimeException('Для создания RSS требуется расширение DOM.');
        }
        $xml = new DOMDocument('1.0', 'UTF-8');
        $xml->formatOutput = true;
        $rss = $xml->createElement('rss');
        $rss->setAttribute('version', '2.0');
        $channel = $xml->createElement('channel');
        $channel->appendChild($xml->createElement('title', self::RSS_TITLE));
        $channel->appendChild($xml->createElement('link', self::RSS_LINK));
        $channel->appendChild($xml->createElement('description', 'Последние публикации учебного сайта.'));
        $channel->appendChild($xml->createElement('language', 'ru'));
        foreach ($this->getNews() as $news) {
            $item = $xml->createElement('item');
            $item->appendChild($xml->createElement('title'))->appendChild($xml->createTextNode($news['title']));
            $item->appendChild($xml->createElement('link', self::RSS_LINK . '#news-' . (int)$news['id']));
            $item->appendChild($xml->createElement('description'))->appendChild($xml->createTextNode($news['description']));
            $item->appendChild($xml->createElement('category'))->appendChild($xml->createTextNode($news['category']));
            $channel->appendChild($item);
        }
        $rss->appendChild($channel);
        $xml->appendChild($rss);
        return $xml->save(__DIR__ . '/rss.xml') !== false;
    }

    public function saveNews(string $title, string $category, string $description): bool
    {
        $title = trim($title);
        $description = trim($description);
        $categoryId = filter_var($category, FILTER_VALIDATE_INT);
        if ($title === '' || $description === '' || !$categoryId) {
            return false;
        }
        $stmt = $this->_db->prepare('INSERT INTO msgs(title, category_id, description) VALUES (:title, :category, :description)');
        return $stmt->execute([':title' => $title, ':category' => $categoryId, ':description' => $description]);
    }

    public function getNews(): array
    {
        $sql = 'SELECT msgs.id, msgs.title, msgs.description, msgs.created_at, categories.name AS category
                FROM msgs JOIN categories ON categories.id = msgs.category_id
                ORDER BY msgs.id DESC';
        return $this->_db->query($sql)->fetchAll();
    }

    public function deleteNews(int $id): bool
    {
        $stmt = $this->_db->prepare('DELETE FROM msgs WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
