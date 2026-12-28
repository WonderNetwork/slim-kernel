<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec as OA;
use ReflectionAttribute;
use ReflectionClass;
use function WonderNetwork\SlimKernel\Collection\collection;

final readonly class ControllerPathItemExtractor {
    /**
     * @param ReflectionClass<covariant object> $ref
     */
    public function getPathItem(ReflectionClass $ref): OA\PathItem {
        /** @var OA\PathItem[] $pathItems */
        $pathItems = collection($ref->getAttributes())
            ->filter(static fn (ReflectionAttribute $attribute) => is_a(
                object_or_class: $attribute->getName(),
                class: OA\PathItem::class,
                allow_string: true,
            ))
            ->map(static fn (ReflectionAttribute $attribute) => $attribute->newInstance())
            ->toArray();

        return array_first($pathItems) ?? new OA\PathItem();
    }
}
