<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Spec as OA;
use OpenApi\Specification;

final readonly class TagSpecification implements WithSpecification {
    public function __construct(private string $tag) {
    }

    public function __invoke(Specification $specification): void {
        $specification->add(
            new OA\Tag(name: $this->tag),
        );
    }
}
