<?php

namespace App\Tests\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProductApiTest extends WebTestCase
{
    public function testProductsEndpointReturnsAllProductsWithAValidApiKey(): void
    {
        $client = static::createClient();
        $productRepository = static::getContainer()->get(ProductRepository::class);

        $client->request('GET', '/api/products', server: [
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_API_KEY' => $_ENV['API_KEY'],
        ]);

        self::assertResponseStatusCodeSame(200);

        $products = json_decode($client->getResponse()->getContent(), true);

        self::assertCount($productRepository->count([]), $products);
    }

    public function testProductsEndpointIsNotAccessibleWithoutAnApiKey(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/products', server: [
            'HTTP_ACCEPT' => 'application/json',
        ]);

        self::assertResponseStatusCodeSame(401);
    }

    public function testProductsEndpointIsNotAccessibleWithAnInvalidApiKey(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/products', server: [
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_API_KEY' => 'invalid-key',
        ]);

        self::assertResponseStatusCodeSame(401);
    }
}
