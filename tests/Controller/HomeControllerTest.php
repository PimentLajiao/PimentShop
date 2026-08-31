<?php

namespace App\Tests\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomeControllerTest extends WebTestCase
{
    public function testHomepageRespondsSuccessfullyAndDisplaysEveryProduct(): void
    {
        $client = static::createClient();
        $productRepository = static::getContainer()->get(ProductRepository::class);

        $client->request('GET', '/');

        self::assertResponseStatusCodeSame(200);
        self::assertSelectorCount($productRepository->count([]), '.product-card');
    }
}
