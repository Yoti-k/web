<?php
declare(strict_types=1);

namespace Lab2\Singleton;

/**
 * Единый объект настроек приложения.
 */
final class Settings
{
    private static ?self $instance = null;
    private array $values = [];

    private function __construct()
    {
        $this->values = [
            'max_connections' => 80,
            'database_name' => 'web_labs',
            'maintenance_mode' => false,
        ];
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function set(string $key, int|string|bool $value): void
    {
        $this->values[$key] = $value;
    }

    public function get(string $key): int|string|bool|null
    {
        return $this->values[$key] ?? null;
    }

    public function all(): array
    {
        return $this->values;
    }

    private function __clone() {}
    public function __wakeup(): void
    {
        throw new \RuntimeException('Экземпляр Settings нельзя восстановить из сериализации.');
    }
}
