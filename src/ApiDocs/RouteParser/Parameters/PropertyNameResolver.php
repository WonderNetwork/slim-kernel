<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser\Parameters;

use OpenApi\Spec\Property;
use ReflectionProperty;
use RuntimeException;

final readonly class PropertyNameResolver {
    public static function of(Property $property): self {
        return new self($property);
    }

    private function __construct(private Property $property) {
    }

    public function getName(): string {
        $name = $this->property->property;

        if (null !== $name) {
            return $name;
        }

        $reflector = $this->property->getReflector();

        if ($reflector instanceof ReflectionProperty) {
            return $reflector->getName();
        }

        throw new RuntimeException('Unable to get required property name');
    }
}
