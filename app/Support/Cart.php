<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Session-backed shopping cart. Only product ids and quantities are stored;
 * names and prices are always read fresh from the database.
 */
class Cart
{
    private const KEY = 'cart';
    private const MAX_PER_ITEM = 10;

    public function __construct(private Session $session)
    {
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $items = $this->items();
        $wanted = ($items[$product->id] ?? 0) + $quantity;
        $this->set($product, $wanted);
    }

    public function set(Product $product, int $quantity): void
    {
        $quantity = min($quantity, $product->stock, self::MAX_PER_ITEM);

        if ($quantity < 1) {
            $this->remove($product);
            return;
        }

        $items = $this->items();
        $items[$product->id] = $quantity;
        $this->session->put(self::KEY, $items);
    }

    public function remove(Product $product): void
    {
        $items = $this->items();
        unset($items[$product->id]);
        $this->session->put(self::KEY, $items);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->items());
    }

    /**
     * Cart rows with the product loaded, ready for display.
     */
    public function lines(): Collection
    {
        $items = $this->items();

        if (empty($items)) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($items))->get()->keyBy('id');

        return collect($items)
            ->filter(fn ($qty, $id) => $products->has($id))
            ->map(fn ($qty, $id) => [
                'product' => $products[$id],
                'quantity' => $qty,
                'total_cents' => $products[$id]->price_cents * $qty,
            ])
            ->values();
    }

    public function totalCents(): int
    {
        return (int) $this->lines()->sum('total_cents');
    }

    private function items(): array
    {
        return $this->session->get(self::KEY, []);
    }
}
