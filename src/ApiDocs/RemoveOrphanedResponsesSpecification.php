<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Specification;

final readonly class RemoveOrphanedResponsesSpecification implements WithSpecification {
    public function __invoke(Specification $specification): void {
        $specification->responses = [];
    }
}
