<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Specification;

interface WithSpecification {
    public function __invoke(Specification $specification): void;
}
