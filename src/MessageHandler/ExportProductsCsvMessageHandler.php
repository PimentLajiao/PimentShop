<?php

namespace App\MessageHandler;

use App\Message\ExportProductsCsvMessage;
use App\Repository\ProductRepository;
use App\Service\ProductCsvExporter;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final class ExportProductsCsvMessageHandler
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly ProductCsvExporter $exporter,
        private readonly Filesystem $filesystem,
        #[Autowire('%app.product_csv_export_path%')]
        private readonly string $exportPath,
    ) {
    }

    public function __invoke(ExportProductsCsvMessage $message): void
    {
        $products = $this->productRepository->findAllOrderedByName();
        $csv = $this->exporter->export($products);

        $this->filesystem->dumpFile($this->exportPath, $csv);
    }
}
