<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser\Parameters;

use OpenApi\Spec\Schema;

final readonly class AttributesMatchingClassFilter {
    /**
     * @param class-string $className
     */
    public function __construct(private string $className) {
    }

    public function __invoke(Schema $schema): bool {
        return $schema->getClassReflector()?->getName() === $this->className;
    }
}
