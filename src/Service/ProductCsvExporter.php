<?php

namespace App\Service;

use App\Entity\Product;
use League\Csv\Writer;

final class ProductCsvExporter
{
    private const HEADER = ['id', 'name', 'description', 'price'];

    /**
     * @param iterable<Product> $products
     */
    public function export(iterable $products): string
    {
        $csv = Writer::fromString();
        $csv->setDelimiter(';');

        $csv->insertOne(self::HEADER);
        $csv->insertAll($this->toRows($products));

        return $csv->toString();
    }

    /**
     * @param iterable<Product> $products
     *
     * @return iterable<list<int|string|null>>
     */
    private function toRows(iterable $products): iterable
    {
        foreach ($products as $product) {
            yield [
                $product->getId(),
                $product->getName(),
                $product->getDescription(),
                $product->getPrice(),
            ];
        }
    }
}
