<?php

namespace App\Command;

use App\Repository\ProductRepository;
use App\Service\ProductCsvExporter;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:products:export-csv',
    description: 'Exporte les produits au format CSV',
)]
final class ExportProductsCsvCommand
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly ProductCsvExporter $exporter,
    ) {
    }

    public function __invoke(
        InputInterface $input,
        OutputInterface $output,
        #[Argument(description: 'Chemin du fichier CSV de sortie')] string $file = 'products.csv',
    ): int {
        $io = new SymfonyStyle($input, $output);

        $products = $this->productRepository->findAllOrderedByName();
        $csv = $this->exporter->export($products);

        file_put_contents($file, $csv);

        $io->success(\sprintf('%d produit(s) exporté(s) vers "%s".', \count($products), $file));

        return Command::SUCCESS;
    }
}
