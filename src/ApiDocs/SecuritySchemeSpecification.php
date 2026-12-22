<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Spec as OAS;
use OpenApi\Specification;

final readonly class SecuritySchemeSpecification implements WithSpecification {
    public function __construct(
        private string $scheme,
    ) {
    }

    public function __invoke(Specification $specification): void {
        $specification->add(
            new OAS\Security\Scheme(
                type: 'http',
                scheme: 'bearer',
                component: $this->scheme,
            ),
        );
    }
}
