<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser\Parameters;

use BackedEnum;
use OpenApi\Spec as OA;
use OpenApi\Undefined;
use ReflectionEnum;
use ReflectionNamedType;
use ReflectionProperty;
use Reflector;
use function WonderNetwork\SlimKernel\Collection\collection;
use function WonderNetwork\SlimKernel\Collection\map;

final readonly class ExtractParametersFromSchema {
    /** @return OA\Parameter[] */
    public function __invoke(OA\Schema $schema): iterable {
        return map(
            $schema->properties ?? [],
            fn (OA\Property $property) => new OA\Parameter(
                name: PropertyNameResolver::of($property)->getName(),
                in: 'query',
                description: $property->schema?->description,
                schema: new OA\Schema(
                    type: $property->schema->type ?? $this->tryTypeFromReflector($property->getReflector()),
                    items: $this->tryItems($property->schema?->items),
                    default: $property->schema->default ?? Undefined::UNDEFINED,
                ),
                example: $this->tryGuessFromEnum($property->schema?->example, $property->schema?->enum),
            ),
        );
    }

    /**
     * @param array<mixed>|string|null $enum
     */
    private function tryGuessFromEnum(mixed $example, null|array|string $enum): string {
        if ($example !== Undefined::UNDEFINED && is_string($example)) {
            return $example;
        }

        $enumClass = $enum;

        // [Enum:class]
        if (is_array($enum) && array_is_list($enum) && 1 === count($enum)) {
            [$enumClass] = $enum;
        }

        if (is_string($enumClass) && enum_exists($enumClass)) {
            $ref = new ReflectionEnum($enumClass);

            if ($ref->isBacked()) {
                /** @var class-string<BackedEnum> $enumClass */
                return collection($enumClass::cases())
                    ->map(static fn (BackedEnum $enum) => $enum->value)
                    ->interpose(', ')
                    ->toString();
            }
        }

        if (is_array($enum)) {
            return implode(', ', $enum);
        }

        return Undefined::UNDEFINED;
    }

    private function tryItems(mixed $items): ?OA\Schema\Items {
        if ($items instanceof OA\Schema\Items) {
            return $items;
        }

        return null;
    }

    private function tryTypeFromReflector(?Reflector $reflector): string {
        if (false === $reflector instanceof ReflectionProperty) {
            return "string";
        }

        $type = $reflector->getType();

        if ($type instanceof ReflectionNamedType) {
            return match ($type->getName()) {
                "int" => "integer",
                "bool" => "boolean",
                default => "string",
            };
        }

        return "string";
    }
}
