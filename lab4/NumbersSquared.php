<?php
declare(strict_types=1);

/** Итератор, возвращающий квадраты целых чисел заданного диапазона. */
final class NumbersSquared implements Iterator
{
    private int $current;

    public function __construct(private int $start, private int $end)
    {
        $this->current = $start;
    }

    public function rewind(): void { $this->current = $this->start; }
    public function current(): int { return $this->current ** 2; }
    public function key(): int { return $this->current; }
    public function next(): void { $this->current++; }
    public function valid(): bool { return $this->current <= $this->end; }
}

$numbers = new NumbersSquared(3, 7);
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>NumbersSquared — SPL</title><link rel="stylesheet" href="css/news.css"></head><body><main class="wrap"><a class="back" href="../index.html">← Все лабораторные</a><header><span>Лабораторная работа №4</span><h1>Итератор квадратов</h1><p>Класс реализует Iterator и позволяет использовать объект в foreach.</p></header><section class="panel"><h2>Квадраты чисел от 3 до 7</h2><ul><?php foreach ($numbers as $number => $square): ?><li><?= $number ?>² = <b><?= $square ?></b></li><?php endforeach; ?></ul></section><p><a href="news.php">Новостная лента с IteratorAggregate →</a></p></main></body></html>