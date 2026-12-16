<?php

namespace App\Support;

class Cart
{
    public const KEY = 'cart';

    /**
     * Isi keranjang: [productId => qty]
     *
     * @return array<int, int>
     */
    public static function items(): array
    {
        return session()->get(self::KEY, []);
    }

    public static function add(int $productId, int $qty = 1): void
    {
        $items = self::items();
        $items[$productId] = min(($items[$productId] ?? 0) + max(1, $qty), 20);
        session()->put(self::KEY, $items);
    }

    public static function update(int $productId, int $qty): void
    {
        $items = self::items();

        if ($qty <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = min($qty, 20);
        }

        session()->put(self::KEY, $items);
    }

    public static function remove(int $productId): void
    {
        $items = self::items();
        unset($items[$productId]);
        session()->put(self::KEY, $items);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }
}
