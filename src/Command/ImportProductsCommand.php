<?php

namespace App\Command;

use App\Service\CSVReader;
use App\Service\CurrencyConverter;
use App\Service\ProductImportService;
use App\Service\Rule\PriceAndStockRule;
use App\Service\Rule\MaxPriceRule;
use App\Service\Rule\DiscontinuedRule;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:import-products',
    description: 'Imports products from a supplier CSV.'
)]
class ImportProductsCommand extends Command
{
    private ManagerRegistry $registry;
    private CSVReader $csvReader;
    private CurrencyConverter $currencyConverter;

    public function __construct(ManagerRegistry $registry, CSVReader $csvReader, CurrencyConverter $currencyConverter)
    {
        parent::__construct();
        $this->registry = $registry;
        $this->csvReader = $csvReader;
        $this->currencyConverter = $currencyConverter;
    }

    protected function configure(): void
    {
        $this
            ->addArgument('csv_path', InputArgument::REQUIRED, 'Path to supplier CSV')
            ->addOption('test', null, InputOption::VALUE_NONE, 'Test mode (do not insert, just simulate)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $csvPath = $input->getArgument('csv_path');
        $testMode = $input->getOption('test') ? true : false;
        $rules = [
            new PriceAndStockRule($this->currencyConverter),
            new MaxPriceRule($this->currencyConverter),
            new DiscontinuedRule(),
        ];
        $service = new ProductImportService($this->registry, $this->csvReader, $rules, $testMode);

        $result = $service->import($csvPath);
        $summary = sprintf(
            "Processed: %d; Imported: %d; Skipped: %d",
            $result['processed'],
            $result['imported'],
            count($result['skipped'])
        );
        $output->writeln('<info>'.$summary.'</info>');
        if (!empty($result['skipped'])) {
            $output->writeln('<comment>Skipped items:</comment>');
            foreach ($result['skipped'] as $skip) {
                $output->writeln(sprintf("Item: %s; Reason: %s",
                    json_encode($skip['item']),
                    $skip['reason']
                ));
            }
        }

        return Command::SUCCESS;
    }
}

