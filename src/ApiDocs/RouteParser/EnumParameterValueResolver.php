<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use BackedEnum;
use ReflectionMethod;
use ReflectionNamedType;
use WonderNetwork\SlimKernel\Accessor\ArrayAccessor;
use function WonderNetwork\SlimKernel\Collection\map;

final readonly class EnumParameterValueResolver {
    /**
     * @return list<string>|null
     */
    public function resolve(string $parameterName, ReflectionMethod $method): ?array {
        foreach ($method->getParameters() as $parameter) {
            if ($parameterName !== $parameter->getName()) {
                continue;
            }

            $type = $parameter->getType();

            if (false === $type instanceof ReflectionNamedType) {
                break;
            }

            $enumClass = $type->getName();

            if (is_subclass_of($enumClass, BackedEnum::class)) {
                return array_values(
                    ArrayAccessor::of(
                        map(
                            $enumClass::cases(),
                            static fn (BackedEnum $enum) => $enum->value,
                        ),
                    )->allString(),
                );
            }

            break;
        }

        return null;
    }
}
