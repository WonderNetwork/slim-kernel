<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli;

use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use WonderNetwork\SlimKernel\ApiDocs\WithSpecificationBundle;
use WonderNetwork\SlimKernel\Cli\InputParams;

interface CommandConfiguration {
    public function configure(Command $command): void;

    public function createBundle(InputParams $params, LoggerInterface $logger): WithSpecificationBundle;
}
