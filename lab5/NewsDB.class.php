<?php
declare(strict_types=1);
require_once __DIR__ . '/INewsDB.class.php';

/** Реализация хранилища новостей на SQLite3. */
final class NewsDB implements INewsDB, IteratorAggregate
{
    public const DB_NAME = 'news.db';
    public const RSS_NAME = 'Yoti Web Lab News';
    public const RSS_TITLE = 'Новостная лента учебного проекта';
    public const RSS_LINK = 'https://yoti1.xsph.ru/lab5/news.php';
    private SQLite3 $_db;

    public function __construct(string $file = __DIR__ . '/data/news.db')
    {
        $directory = dirname($file);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Не удалось создать каталог базы данных.');
        }
        $this->_db = new SQLite3($file);
        $this->_db->enableExceptions(true);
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
        $count = (int)$this->_db->querySingle('SELECT COUNT(*) FROM categories');
        if ($count === 0) {
            $insert = $this->_db->prepare('INSERT INTO categories(name) VALUES (:name)');
            $categories = file(__DIR__ . '/news.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            if ($categories === []) {
                $categories = ['Новости университета', 'Технологии', 'События', 'Объявления'];
            }
            foreach (array_unique(array_map('trim', $categories)) as $name) {
                $insert->bindValue(':name', $name, SQLITE3_TEXT);
                $insert->execute();
                $insert->reset();
            }
        }
        $newsCount = (int)$this->_db->querySingle('SELECT COUNT(*) FROM msgs');
        if ($newsCount === 0) {
            $categoryId = (int)$this->_db->querySingle("SELECT id FROM categories ORDER BY id LIMIT 1");
            $stmt = $this->_db->prepare('INSERT INTO msgs(title, category_id, description) VALUES (:title, :category, :description)');
            $stmt->bindValue(':title', 'Добро пожаловать в новостную ленту', SQLITE3_TEXT);
            $stmt->bindValue(':category', $categoryId, SQLITE3_INTEGER);
            $stmt->bindValue(':description', 'Это демонстрационная запись. Добавьте собственную новость с помощью формы выше.', SQLITE3_TEXT);
            $stmt->execute();
        }
    }

    public function getCategories(): array
    {
        $result = $this->_db->query('SELECT id, name FROM categories ORDER BY name');
        $items = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $items[] = $row;
        }
        return $items;
    }

    public function saveNews(string $title, string $category, string $description): bool
    {
        $title = trim($title);
        $description = trim($description);
        if ($title === '' || $description === '') {
            return false;
        }
        $categoryId = filter_var($category, FILTER_VALIDATE_INT);
        if (!$categoryId) {
            return false;
        }
        $stmt = $this->_db->prepare('INSERT INTO msgs(title, category_id, description) VALUES (:title, :category, :description)');
        $stmt->bindValue(':title', $title, SQLITE3_TEXT);
        $stmt->bindValue(':category', $categoryId, SQLITE3_INTEGER);
        $stmt->bindValue(':description', $description, SQLITE3_TEXT);
        return $stmt->execute() !== false;
    }

    public function getNews(): array
    {
        $result = $this->_db->query('SELECT msgs.id, msgs.title, msgs.description, msgs.created_at, categories.name AS category
            FROM msgs JOIN categories ON categories.id = msgs.category_id
            ORDER BY msgs.id DESC');
        $items = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $items[] = $row;
        }
        return $items;
    }

    public function deleteNews(int $id): bool
    {
        $stmt = $this->_db->prepare('DELETE FROM msgs WHERE id = :id');
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $result = $stmt->execute();
        return $result !== false && $this->_db->changes() > 0;
    }


    /** Создаёт RSS 2.0 на основе записей из SQLite. */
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
        $channel->appendChild($xml->createElement('generator', self::RSS_NAME));
        foreach ($this->getNews() as $news) {
            $item = $xml->createElement('item');
            $item->appendChild($xml->createElement('title'))->appendChild($xml->createTextNode($news['title']));
            $item->appendChild($xml->createElement('link', self::RSS_LINK . '#news-' . (int)$news['id']));
            $item->appendChild($xml->createElement('description'))->appendChild($xml->createTextNode($news['description']));
            $item->appendChild($xml->createElement('category'))->appendChild($xml->createTextNode($news['category']));
            $item->appendChild($xml->createElement('guid', self::RSS_LINK . '#news-' . (int)$news['id']));
            $channel->appendChild($item);
        }
        $rss->appendChild($channel);
        $xml->appendChild($rss);
        return $xml->save(__DIR__ . '/rss.xml') !== false;
    }

    /** Возвращает категории через стандартный интерфейс SPL. */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->getCategories());
    }

    public function __destruct()
    {
        if (isset($this->_db)) {
            $this->_db->close();
        }
    }
}
