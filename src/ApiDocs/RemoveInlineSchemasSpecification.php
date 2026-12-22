<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Spec\Schema;
use OpenApi\Specification;
use function WonderNetwork\SlimKernel\Collection\filter;

final readonly class RemoveInlineSchemasSpecification implements WithSpecification {
    public function __invoke(Specification $specification): void {
        $specification->schemas = array_values(filter(
            $specification->schemas,
            static fn (Schema $schema) => false === $schema->isAuthored('component'),
        ));
    }
}
