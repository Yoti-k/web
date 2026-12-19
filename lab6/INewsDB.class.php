<?php
declare(strict_types=1);

/** Контракт операций с новостями. */
interface INewsDB
{
    public function saveNews(string $title, string $category, string $description): bool;
    public function getNews(): array;
    public function deleteNews(int $id): bool;
}
