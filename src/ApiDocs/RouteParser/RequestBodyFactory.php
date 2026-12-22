<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec as OA;
use ReflectionMethod;
use ReflectionNamedType;
use RuntimeException;
use function WonderNetwork\SlimKernel\Collection\filter;

final readonly class RequestBodyFactory {
    public function create(ReflectionMethod $method): ?OA\RequestBody {
        $params = filter($method->getParameters(), HasPayloadAttribute::request());
        $params = filter($params, LacksIgnoreDocsAttribute::some());

        if (count($params) === 0) {
            return null;
        }

        $param = array_first($params);
        $reflectionClass = $param->getDeclaringClass();

        if (null === $reflectionClass) {
            throw new RuntimeException("Expected a class parameter");
        }
        $class = $reflectionClass->getName();

        if (count($params) >= 2) {
            // we only get class params here either way:
            throw new RuntimeException("Multiple input params not supported for route: $class");
        }
        $paramType = $param->getType();

        if (false === $paramType instanceof ReflectionNamedType) {
            throw new RuntimeException(
                sprintf(
                    'Parameter %s of %s::__invoke() is not correctly typehinted',
                    $param->getName(),
                    $class,
                ),
            );
        }

        return new OA\RequestBody(
            content: new OA\MediaType\Json(
                ref: $paramType->getName(),
            ),
        );
    }
}
