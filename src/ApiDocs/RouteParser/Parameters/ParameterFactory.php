<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser\Parameters;

use OpenApi\Spec as OA;
use OpenApi\Specification;
use ReflectionNamedType;
use ReflectionParameter;
use function WonderNetwork\SlimKernel\Collection\collection;

final readonly class ParameterFactory {
    private FindSchemaByClassName $findSchemaByClassName;

    public function __construct(Specification $specification) {
        $this->findSchemaByClassName = new FindSchemaByClassName($specification);
    }

    /** @return array<string, OA\Parameter> */
    public function create(ReflectionParameter ...$params): array {
        return collection($params)
            ->map(static fn (ReflectionParameter $parameter) => $parameter->getType())
            ->map(static fn (ReflectionNamedType $type) => $type->getName())
            ->map($this->findSchemaByClassName)
            ->mapcat(new ExtractParametersFromSchema())
            ->indexBy(static fn (OA\Parameter $parameter) => $parameter->name)
            ->toArray();
    }
}
