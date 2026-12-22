<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli;

use DI\Container;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use WonderNetwork\SlimKernel\ApiDocs\InfoSpecification;
use WonderNetwork\SlimKernel\ApiDocs\RemoveInlineSchemasSpecification;
use WonderNetwork\SlimKernel\ApiDocs\RemoveOrphanedResponsesSpecification;
use WonderNetwork\SlimKernel\ApiDocs\RemoveParameterIdentifiersSpecification;
use WonderNetwork\SlimKernel\ApiDocs\RouteParser\ExtractOperationsFromRoutesSpecification;
use WonderNetwork\SlimKernel\ApiDocs\SecuritySchemeSpecification;
use WonderNetwork\SlimKernel\ApiDocs\ServerSpecification;
use WonderNetwork\SlimKernel\ApiDocs\TagSpecification;
use WonderNetwork\SlimKernel\ApiDocs\WithSpecificationBundle;
use WonderNetwork\SlimKernel\Cli\InputParams;

final readonly class StandardBundle implements CommandConfiguration {
    public Container $container;

    public function __construct() {
        $this->container = new Container();
    }

    public function configure(Command $command): void {
        $command->addOption(
            name: 'routes',
            mode: InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY,
        );
        $command->addOption(
            name: 'api-version',
            mode: InputOption::VALUE_REQUIRED,
        );
        $command->addOption(
            name: 'title',
            mode: InputOption::VALUE_REQUIRED,
        );
        $command->addOption(
            name: 'security-scheme',
            mode: InputOption::VALUE_REQUIRED,
        );
        $command->addOption(
            name: 'ignore-undocumented',
            mode: InputOption::VALUE_NONE,
        );
        $command->addOption(
            name: 'server',
            mode: InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY,
            default: [],
        );
        $command->addOption(
            name: 'skip-documentation',
            mode: InputOption::VALUE_NONE | InputOption::VALUE_NEGATABLE,
        );
    }

    public function createBundle(InputParams $params, LoggerInterface $logger): WithSpecificationBundle {
        $title = $params->options->string('title');
        $version = $params->options->string('api-version');
        $securityScheme = $params->options->string('security-scheme');
        $obeySkipDocumentation = $params->options->bool('skip-documentation', true);
        $ignoreUncodumented = $params->options->bool('ignore-undocumented');
        $routeFiles = $params->options->at('routes')->allString();
        $servers = $params->options->at('server')->listString();

        return WithSpecificationBundle::of(
            new InfoSpecification($title, $version),
            new SecuritySchemeSpecification($securityScheme),
            new RemoveOrphanedResponsesSpecification(),
            new RemoveInlineSchemasSpecification(),
            new ExtractOperationsFromRoutesSpecification(
                container: $this->container,
                logger: $logger,
                ignoreUncodumented: $ignoreUncodumented,
                routeFiles: $routeFiles,
                obeySkipDocumentation: $obeySkipDocumentation,
                title: $title,
                securityScheme: $securityScheme,
            ),
            new TagSpecification($title),
            new ServerSpecification($servers),
            new RemoveParameterIdentifiersSpecification(),
        );
    }
}
