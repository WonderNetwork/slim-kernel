<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec as OA;
use OpenApi\Specification;
use WonderNetwork\SlimKernel\ApiDocs\WithSpecification;

final readonly class MinimumValidSpecification implements WithSpecification {
    public function __invoke(Specification $specification): void {
        $specification->add(
            new OA\Info(
                title: "Example",
            ),
            new OA\Example(
                component: 'At least one component is required',
            ),
        );
    }
}
