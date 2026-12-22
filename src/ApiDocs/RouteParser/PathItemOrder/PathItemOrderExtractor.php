<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser\PathItemOrder;

use OpenApi\Spec as OA;
use ReflectionAttribute;
use ReflectionClass;
use RuntimeException;
use WonderNetwork\SlimKernel\ApiDocs\VendorProperty;
use function WonderNetwork\SlimKernel\Collection\collection;

final readonly class PathItemOrderExtractor {
    /**
     * @param ReflectionClass<object> $ref
     */
    public function getOrder(ReflectionClass $ref): int {
        $order = collection($ref->getAttributes(OA\PathItem::class))->reduce(
            function: static fn (int $order, ReflectionAttribute $attr) => $attr
                ->getArguments()['x'][VendorProperty::Order->value] ?? $order,
            startValue: 0,
        );

        return is_int($order)
            ? $order
            : throw new RuntimeException(sprintf("Order must be a string: %s", $ref->getName()));
    }
}
