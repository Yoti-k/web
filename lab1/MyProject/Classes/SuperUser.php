<?php
declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Пользователь с дополнительной ролью и правами администратора.
 */
class SuperUser extends User implements SuperUserInterface
{
    public string $role;
    public static int $superUserCount = 0;

    /**
     * Создаёт суперпользователя с указанной ролью.
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    /**
     * Переопределяет регистрацию: считает суперпользователей отдельно.
     */
    protected function register(): void
    {
        self::$superUserCount++;
    }

    /**
     * Возвращает HTML-карточку суперпользователя.
     */
    public function showInfo(): string
    {
        $name = htmlspecialchars($this->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $login = htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $role = htmlspecialchars($this->role, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return '<article class="user-card admin-card">'
            . '<span class="user-role">Суперпользователь</span>'
            . '<h2>' . $name . '</h2>'
            . '<p><strong>Логин:</strong> ' . $login . '</p>'
            . '<p><strong>Роль:</strong> ' . $role . '</p>'
            . '</article>';
    }

    /**
     * Возвращает данные в виде ассоциативного массива.
     *
     * @return array{name:string, login:string, role:string}
     */
    public function getInfo(): array
    {
        return [
            'name' => $this->name,
            'login' => $this->login,
            'role' => $this->role,
        ];
    }
}
