<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Spec as OAS;
use OpenApi\Specification;

final readonly class InfoSpecification implements WithSpecification {
    public function __construct(
        private string $title,
        private string $version,
    ) {
    }

    public function __invoke(Specification $specification): void {
        $specification->add(
            new OAS\Info(
                title: $this->title,
                version: $this->version,
            ),
        );
    }
}
