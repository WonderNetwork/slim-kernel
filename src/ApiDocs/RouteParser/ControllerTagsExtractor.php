<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec as OA;
use ReflectionAttribute;
use ReflectionClass;
use RuntimeException;
use WonderNetwork\SlimKernel\Accessor\ArrayAccessor;
use function WonderNetwork\SlimKernel\Collection\collection;

final readonly class ControllerTagsExtractor {
    /**
     * @param ReflectionClass<covariant object> $ref
     * @return list<string>
     */
    public function getTags(ReflectionClass $ref, string $title): array {
        $tags = collection($ref->getAttributes(OA\PathItem::class))->reduce(
            static fn (array $tags, ReflectionAttribute $attr) => $attr
                ->getArguments()['tags'] ?? $tags,
            [$title],
        );

        return is_array($tags)
            ? ArrayAccessor::of($tags)->listString()
            : throw new RuntimeException("Tags must be an array");
    }
}
