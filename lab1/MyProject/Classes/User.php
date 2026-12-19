<?php
declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Обычный пользователь системы.
 */
class User extends AbstractUser
{
    public string $name;
    public string $login;
    private string $password;

    public static int $userCount = 0;

    /**
     * Создаёт пользователя и регистрирует его в статистике.
     */
    public function __construct(string $name, string $login, string $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;
        $this->register();
    }

    /**
     * Увеличивает количество созданных обычных пользователей.
     */
    protected function register(): void
    {
        self::$userCount++;
    }

    /**
     * Формирует безопасный для HTML вывод данных пользователя.
     */
    public function showInfo(): string
    {
        $name = htmlspecialchars($this->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $login = htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return '<article class="user-card">'
            . '<span class="user-role">Пользователь</span>'
            . '<h2>' . $name . '</h2>'
            . '<p><strong>Логин:</strong> ' . $login . '</p>'
            . '</article>';
    }

    /**
     * Сообщает об удалении объекта.
     */
    public function __destruct()
    {
        echo '<p class="notice">Объект пользователя ' .
            htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') .
            ' уничтожен.</p>';
    }
}
