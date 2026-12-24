<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec as OA;
use ReflectionAttribute;
use ReflectionClass;
use function WonderNetwork\SlimKernel\Collection\map;

final readonly class ControllerPathItemExtractor {
    /**
     * @param ReflectionClass<object> $ref
     */
    public function getPathItem(ReflectionClass $ref): OA\PathItem {
        /** @var OA\PathItem[] $pathItems */
        $pathItems = map(
            $ref->getAttributes(OA\PathItem::class),
            static fn (ReflectionAttribute $attribute) => $attribute->newInstance(),
        );

        return array_first($pathItems) ?? new OA\PathItem();
    }
}
