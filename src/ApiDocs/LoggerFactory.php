<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use Monolog\Logger;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use WonderNetwork\SlimKernel\Cli\Logging\ConsoleIo;
use WonderNetwork\SlimKernel\Cli\Logging\ConsoleIoStack;
use WonderNetwork\SlimKernel\Cli\Logging\CurrentConsoleInput;
use WonderNetwork\SlimKernel\Cli\Logging\CurrentConsoleOutput;
use WonderNetwork\SlimKernel\Cli\Logging\Handler\ConsoleHandler;
use WonderNetwork\SlimKernel\Cli\Logging\Processor\ConsoleCommandProcessor;

final readonly class LoggerFactory {
    public function __construct(private InputInterface $input, private OutputInterface $output) {
    }

    public function createLogger(): LoggerInterface {
        $stack = new ConsoleIoStack();
        $stack->push(new ConsoleIo($this->input, $this->output));

        $handler = new ConsoleHandler(new CurrentConsoleOutput($stack));
        $processor = new ConsoleCommandProcessor(new CurrentConsoleInput($stack));

        $logger = new Logger('api-docs');
        $logger->pushHandler($handler);
        $logger->pushProcessor($processor);

        set_error_handler(
            callback: static function (int $errno, string $errstr) use ($logger): bool {
                $logger->warning($errstr);

                return true;
            },
            error_levels: E_USER_DEPRECATED,
        );

        return $logger;
    }
}
