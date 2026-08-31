<?php

namespace App\Service;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

final class CartService
{
    private const SESSION_KEY = 'cart';
    private const MIN_QUANTITY = 1;
    private const MAX_QUANTITY = 100;

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly ProductRepository $productRepository,
    ) {
    }

    public function count(): int
    {
        return array_sum($this->requestStack->getSession()->get(self::SESSION_KEY, []));
    }

    public function add(int $productId, int $quantity): void
    {
        $quantity = max(self::MIN_QUANTITY, min(self::MAX_QUANTITY, $quantity));

        $session = $this->requestStack->getSession();
        $cart = $session->get(self::SESSION_KEY, []);
        $cart[$productId] = min(self::MAX_QUANTITY, ($cart[$productId] ?? 0) + $quantity);

        $session->set(self::SESSION_KEY, $cart);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $quantity = max(self::MIN_QUANTITY, min(self::MAX_QUANTITY, $quantity));

        $session = $this->requestStack->getSession();
        $cart = $session->get(self::SESSION_KEY, []);

        if (!\array_key_exists($productId, $cart)) {
            return;
        }

        $cart[$productId] = $quantity;

        $session->set(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $session = $this->requestStack->getSession();
        $cart = $session->get(self::SESSION_KEY, []);

        unset($cart[$productId]);

        $session->set(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        $this->requestStack->getSession()->remove(self::SESSION_KEY);
    }

    /**
     * @return list<array{product: Product, quantity: int, subtotal: float}>
     */
    public function getItems(): array
    {
        $cart = $this->requestStack->getSession()->get(self::SESSION_KEY, []);

        if (!$cart) {
            return [];
        }

        $products = $this->productRepository->findBy(['id' => array_keys($cart)]);
        $items = [];

        foreach ($products as $product) {
            $quantity = $cart[$product->getId()];
            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product->getPrice() * $quantity,
            ];
        }

        return $items;
    }

    public function total(): float
    {
        return array_sum(array_column($this->getItems(), 'subtotal'));
    }
}
