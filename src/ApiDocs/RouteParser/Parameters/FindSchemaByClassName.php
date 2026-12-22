<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser\Parameters;

use OpenApi\Spec as OA;
use OpenApi\Specification;
use RuntimeException;
use function WonderNetwork\SlimKernel\Collection\collection;

final readonly class FindSchemaByClassName {
    public function __construct(private Specification $specification) {
    }

    /**
     * @param class-string $className
     */
    public function __invoke(string $className): OA\Schema {
        $schema = collection($this->specification->schemas)->find(
            new AttributesMatchingClassFilter($className),
        );

        if ($schema instanceof OA\Schema) {
            return $schema;
        }

        throw new RuntimeException('Couldn’t find schema: '.$className);
    }
}
