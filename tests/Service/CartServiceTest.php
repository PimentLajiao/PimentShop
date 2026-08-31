<?php

namespace App\Tests\Service;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\CartService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class CartServiceTest extends TestCase
{
    public function testTotalSumsSubtotalsOfEveryCartLine(): void
    {
        $espelette = $this->createProduct(1, 1.99);
        $cayenne = $this->createProduct(2, 4.99);

        $cartService = $this->createCartService(
            cart: [1 => 3, 2 => 2],
            products: [$espelette, $cayenne],
        );

        // (1.99 * 3) + (4.99 * 2) = 5.97 + 9.98 = 15.95
        self::assertEqualsWithDelta(15.95, $cartService->total(), 0.001);
    }

    public function testTotalIsZeroWhenCartIsEmpty(): void
    {
        $cartService = $this->createCartService(cart: [], products: []);

        self::assertEqualsWithDelta(0.0, $cartService->total(), 0.001);
    }

    private function createCartService(array $cart, array $products): CartService
    {
        $session = $this->createStub(SessionInterface::class);
        $session->method('get')->willReturn($cart);

        $requestStack = $this->createStub(RequestStack::class);
        $requestStack->method('getSession')->willReturn($session);

        $productRepository = $this->createStub(ProductRepository::class);
        $productRepository->method('findBy')->willReturn($products);

        return new CartService($requestStack, $productRepository);
    }

    private function createProduct(int $id, float $price): Product
    {
        $product = new Product();
        $product->setPrice($price);

        $idProperty = new \ReflectionProperty(Product::class, 'id');
        $idProperty->setValue($product, $id);

        return $product;
    }
}
