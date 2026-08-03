<?php

namespace App\Command;

use App\Service\CsvImporter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:import-csv', description: 'Importe un CSV en base')]
class ImportCsvCommand extends Command
{
    public function __construct(private CsvImporter $importer)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('file', InputArgument::REQUIRED, 'Chemin du fichier CSV');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $filePath = $input->getArgument('file');

        if (!file_exists($filePath)) {
            $io->error("Fichier introuvable : $filePath");
            return Command::FAILURE;
        }

        $count = $this->importer->import($filePath);

        $io->success("$count lignes importées.");
        return Command::SUCCESS;
    }
}
