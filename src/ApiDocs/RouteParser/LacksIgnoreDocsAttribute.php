<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use ReflectionParameter;
use WonderNetwork\SlimKernel\ApiDocs\Attributes\IgnoreInputParamDocs;

final readonly class LacksIgnoreDocsAttribute {
    public static function some(): self {
        return new self();
    }

    private function __construct() {
    }

    public function __invoke(ReflectionParameter $parameter): bool {
        return 0 === count($parameter->getAttributes(IgnoreInputParamDocs::class));
    }
}
