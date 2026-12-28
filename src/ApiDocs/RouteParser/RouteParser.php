<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use FastRoute\RouteParser\Std;
use OpenApi\Builder;
use OpenApi\Spec as OA;
use OpenApi\Spec\Security\Requirement as Security;
use OpenApi\Specification;
use OpenApi\Utils\Pipeline;
use Psr\Log\LoggerInterface;
use ReflectionClass;
use ReflectionException;
use RuntimeException;
use Slim\Interfaces\RouteInterface;
use WonderNetwork\SlimKernel\ApiDocs\Attributes\SkipDocumentation;
use WonderNetwork\SlimKernel\ApiDocs\RouteParser\Parameters\ParameterFactory;
use function WonderNetwork\SlimKernel\Collection\collection;
use function WonderNetwork\SlimKernel\Collection\filter;

final readonly class RouteParser {
    private Security $security;
    private RequestBodyFactory $requestBodyFactory;
    private ControllerPathItemExtractor $controllerPathItemExtractor;
    private EnumParameterValueResolver $enumParameterValueResolver;

    public function __construct(
        private LoggerInterface $logger,
        private string $title,
        string $securityScheme,
        private bool $obeySkipDocumentation,
    ) {
        $this->security = new Security(scheme: $securityScheme);
        $this->requestBodyFactory = new RequestBodyFactory();
        $this->controllerPathItemExtractor = new ControllerPathItemExtractor();
        $this->enumParameterValueResolver = new EnumParameterValueResolver();
    }

    /**
     * @throws UndocumentedResponsesException
     */
    public function parse(Specification $specification, RouteInterface $route): void {
        $callable = $route->getCallable();

        if (false === is_string($callable) || false === class_exists($callable)) {
            // no handling of closure routes
            return;
        }

        try {
            $ref = new ReflectionClass($callable);
            $invoke = $ref->getMethod('__invoke');
        } catch (ReflectionException) {
            return;
        }

        if ($this->obeySkipDocumentation && count($ref->getAttributes(SkipDocumentation::class)) > 0) {
            return;
        }

        // parse Responses et.al.
        $fileName = $ref->getFileName()
            ?: throw new RuntimeException("Failed to get filename for class $callable");
        $result = new Builder($this->logger)
            ->withSpecification(new MinimumValidSpecification())
            ->withAugmenters(
                fn (Pipeline $augmenters) => $augmenters->configure(['cleanup.enabled' => false]),
            )
            ->addSource($fileName)
            ->build()
            ->specification()
            ?? throw new RuntimeException("Failed to build route specification for $callable");

        // copy inline schemas:
        $specification->add(
            ...
            filter(
                $result->schemas,
                static fn (OA\Schema $schema) => $schema->isAuthored('component'),
            ),
        );

        /** @var list<OA\Response> $responses */
        $responses = collection($result->pathItems)
            ->mapcat(static fn (OA\PathItem $pathItem) => $pathItem->responses ?? [])
            ->concat($result->responses)
            ->values()
            ->toArray();

        if (0 === count($responses)) {
            throw new UndocumentedResponsesException("No responses found for $callable");
        }

        $pathItem = $this->controllerPathItemExtractor->getPathItem($ref);
        $requestBody = $this->requestBodyFactory->create($invoke);
        $queryParams = filter($invoke->getParameters(), HasPayloadAttribute::query());

        $parameters = new ParameterFactory($specification)->create(...$queryParams);

        [$expressions] = new Std()->parse($route->getPattern());
        $parameters += collection($expressions)
            ->filter(static fn (string|array $segment) => is_array($segment))
            ->map(fn (array $segment) => new OA\Parameter(
                name: $segment[0],
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: "string",
                    enum: $this->enumParameterValueResolver->resolve(
                        parameterName: $segment[0],
                        method: $invoke,
                    ),
                ),
                component: $segment[0],
            ))
            ->indexBy(static fn (OA\Parameter $parameter) => $parameter->component)
            ->toArray();

        $parameters = array_values($parameters);

        $pattern = collection($expressions)
            ->map(
                static fn (string|array $segment) => is_array($segment)
                    ? sprintf("{%s}", array_first($segment))
                    : $segment,
            )
            ->toString();

        $security = array_reduce(
            $pathItem->security ?? [],
            static fn (Security $aggregate, Security $security) => new Security(
                scheme: $aggregate->scheme ?? $security->scheme,
                scopes: $aggregate->scopes ?? $security->scopes,
            ),
            $this->security,
        );

        foreach (Operation::fromRoute($route) as $operation) {
            $specification->add(
                new OA\Operation(
                    path: $pattern,
                    method: $operation->method,
                    operationId: $operation->id,
                    summary: $pathItem->summary ?? null,
                    description: $pathItem->description ?? "",
                    tags: $pathItem->tags ?? [$this->title],
                    parameters: $parameters,
                    requestBody: $requestBody,
                    responses: $responses,
                    security: [$security],
                    x: $pathItem->x,
                ),
            );
        }
    }
}
