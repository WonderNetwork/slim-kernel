<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Specification;
use Psr\Container\ContainerInterface;
use Psr\Log\LoggerInterface;
use WonderNetwork\SlimKernel\ApiDocs\RouteParser\PathItemOrder\OrderOperations;
use WonderNetwork\SlimKernel\ApiDocs\RouteParser\PathItemOrder\RemoveOrderPropertyFromOperation;
use WonderNetwork\SlimKernel\ApiDocs\WithSpecification;

final readonly class ExtractOperationsFromRoutesSpecification implements WithSpecification {
    private RouteParser $parser;

    /**
     * @param string[] $routeFiles
     */
    public function __construct(
        private ContainerInterface $container,
        private LoggerInterface $logger,
        private bool $ignoreUncodumented,
        private array $routeFiles,
        bool $obeySkipDocumentation,
        string $title,
        string $securityScheme,
    ) {
        $this->parser = new RouteParser($logger, $title, $securityScheme, $obeySkipDocumentation);
    }

    public function __invoke(Specification $specification): void {
        foreach (new RoutesExtractor($this->container)->iterate(...$this->routeFiles) as $route) {
            try {
                $this->parser->parse($specification, $route);
            } catch (UndocumentedResponsesException $e) {
                if (false === $this->ignoreUncodumented) {
                    throw $e;
                }

                $this->logger->notice($e->getMessage());
            }
        }

        usort($specification->operations, new OrderOperations());
        $specification->operations = array_map(
            new RemoveOrderPropertyFromOperation(),
            $specification->operations,
        );
    }
}
