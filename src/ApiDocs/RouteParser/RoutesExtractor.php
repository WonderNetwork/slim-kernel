<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use Psr\Container\ContainerInterface;
use RuntimeException;
use Slim\CallableResolver;
use Slim\Interfaces\RouteInterface;
use Slim\Psr7\Factory\ResponseFactory;
use Slim\Routing\RouteCollectorProxy;

final readonly class RoutesExtractor {
    public function __construct(private ContainerInterface $container) {
    }

    /** @return iterable<RouteInterface> */
    public function iterate(string ...$paths): iterable {
        foreach ($paths as $file) {
            if (false === file_exists($file)) {
                throw new RuntimeException("Routes file '$file' not found");
            }

            $closure = require $file;

            if (false === is_callable($closure)) {
                throw new RuntimeException("Routes file '$file' should be callable");
            }

            $app = new RouteCollectorProxy(
                responseFactory: new ResponseFactory(),
                callableResolver: new CallableResolver(),
                container: $this->container,
            );
            $closure($app);

            yield from $app->getRouteCollector()->getRoutes();
        }
    }
}
