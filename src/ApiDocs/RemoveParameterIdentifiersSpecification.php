<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Specification;
use OpenApi\Undefined;

final readonly class RemoveParameterIdentifiersSpecification implements WithSpecification {
    public function __invoke(Specification $specification): void {
        foreach ($specification->operations as $op) {
            $parameters = $op->parameters ?? [];

            foreach ($parameters as $parameter) {
                $parameter->parameter = Undefined::UNDEFINED;
            }
        }
    }
}
