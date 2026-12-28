<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec\HttpMethod;
use Slim\Interfaces\RouteInterface;

final readonly class Operation {
    /** @return self[] */
    public static function fromRoute(RouteInterface $route): iterable {
        $needsMethodSuffix = count($route->getMethods()) > 1;

        $name = $route->getName();

        foreach ($route->getMethods() as $method) {
            $operationId = $name;

            if ($needsMethodSuffix && $name) {
                $operationId = sprintf('%s_%s', $name, strtolower($method));
            }

            if (null === $operationId) {
                $operationId = ucfirst(strtolower($method)).ucwords(
                    rtrim((string) preg_replace('/[^a-z0-9]+/', ' ', $route->getPattern())),
                );
            }

            yield new self($operationId, HttpMethod::from(strtolower($method)));
        }
    }

    private function __construct(
        public string $id,
        public HttpMethod $method,
    ) {
    }
}
