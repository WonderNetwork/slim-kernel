<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec as OA;
use ReflectionAttribute;
use ReflectionClass;
use RuntimeException;
use function WonderNetwork\SlimKernel\Collection\collection;

final readonly class ControllerDescriptionExtractor {
    /**
     * @param ReflectionClass<object> $ref
     */
    public function getDescription(ReflectionClass $ref): string {
        $description = collection($ref->getAttributes(OA\PathItem::class))->reduce(
            static fn (string $description, ReflectionAttribute $attr) => $attr
                ->getArguments()['description'] ?? $description,
            "",
        );

        return is_string($description)
            ? $description
            : throw new RuntimeException("Description must be a string");
    }
}
