<?php
declare(strict_types=1);

/** Модель демонстрационных товаров. */
final class Product
{
    public function all(): array
    {
        return [
            ['id' => 1, 'name' => 'Ноутбук', 'price' => 74990, 'description' => 'Портативный компьютер для работы и учёбы.'],
            ['id' => 2, 'name' => 'Монитор', 'price' => 18990, 'description' => 'Монитор с IPS-матрицей.'],
            ['id' => 3, 'name' => 'Клавиатура', 'price' => 3990, 'description' => 'Механическая клавиатура.'],
        ];
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }
        return null;
    }
}
