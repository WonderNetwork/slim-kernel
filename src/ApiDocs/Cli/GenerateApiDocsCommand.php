<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli;

use OpenApi\Builder;
use OpenApi\Loggers\RenderingLogger;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use WonderNetwork\SlimKernel\ApiDocs\LoggerFactory;
use WonderNetwork\SlimKernel\Cli\InputParams;

#[AsCommand('generate-api-docs')]
final class GenerateApiDocsCommand extends Command {
    private InputParams $params;
    private LoggerInterface $logger;
    private Builder $builder;

    public function __construct(
        private readonly CommandConfiguration $commandConfiguration,
    ) {
        parent::__construct();
    }

    protected function configure(): void {
        $this->addOption(
            name: 'data-transfer',
            mode: InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY,
        );

        $this->addOption(
            name: 'output',
            mode: InputOption::VALUE_REQUIRED,
            description: 'Write resulting JSON to file',
            default: 'php://stdout',
        );

        $this->commandConfiguration->configure($this);
    }

    protected function initialize(InputInterface $input, OutputInterface $output): void {
        $this->params = InputParams::ofInput($input);
        $this->logger = new LoggerFactory($input, $output)->createLogger();

        $this->builder = new Builder(
            new RenderingLogger($this->logger),
        );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int {
        file_put_contents(
            $this->params->options->string('output'),
            $this->builder
                ->addSource($this->params->options->at('data-transfer')->allString())
                ->withSpecification(
                    $this->commandConfiguration->createBundle(
                        params: $this->params,
                        logger: $this->logger,
                    ),
                )
                ->build()
                ->toJson(),
        );

        return self::SUCCESS;
    }
}
