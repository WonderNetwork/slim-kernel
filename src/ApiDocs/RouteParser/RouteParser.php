<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use FastRoute\RouteParser\Std;
use OpenApi\Builder;
use OpenApi\Spec as OA;
use OpenApi\Specification;
use OpenApi\Utils\Pipeline;
use Psr\Log\LoggerInterface;
use ReflectionClass;
use ReflectionException;
use RuntimeException;
use Slim\Interfaces\RouteInterface;
use WonderNetwork\SlimKernel\ApiDocs\Attributes\SkipDocumentation;
use WonderNetwork\SlimKernel\ApiDocs\RouteParser\Parameters\ParameterFactory;
use WonderNetwork\SlimKernel\ApiDocs\RouteParser\PathItemOrder\PathItemOrderExtractor;
use WonderNetwork\SlimKernel\ApiDocs\VendorProperty;
use function WonderNetwork\SlimKernel\Collection\collection;
use function WonderNetwork\SlimKernel\Collection\filter;

final readonly class RouteParser {
    private OA\Security\Requirement $security;
    private RequestBodyFactory $requestBodyFactory;
    private ControllerDescriptionExtractor $controllerDescriptionExtractor;
    private ControllerTagsExtractor $controllerTagsExtractor;
    private PathItemOrderExtractor $pathItemOrderExtractor;
    private EnumParameterValueResolver $enumParameterValueResolver;

    public function __construct(
        private LoggerInterface $logger,
        private string $title,
        string $securityScheme,
        private bool $obeySkipDocumentation,
    ) {
        $this->security = new OA\Security\Requirement(scheme: $securityScheme);
        $this->requestBodyFactory = new RequestBodyFactory();
        $this->controllerDescriptionExtractor = new ControllerDescriptionExtractor();
        $this->controllerTagsExtractor = new ControllerTagsExtractor();
        $this->pathItemOrderExtractor = new PathItemOrderExtractor();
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

        $description = $this->controllerDescriptionExtractor->getDescription($ref);
        $tags = $this->controllerTagsExtractor->getTags($ref, $this->title);
        $order = $this->pathItemOrderExtractor->getOrder($ref);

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

        foreach (Operation::fromRoute($route) as $operation) {
            $specification->add(
                new OA\Operation(
                    path: $pattern,
                    method: $operation->method,
                    operationId: $operation->id,
                    description: $description,
                    tags: $tags,
                    parameters: $parameters,
                    requestBody: $requestBody,
                    responses: $responses,
                    security: [$this->security],
                    x: [VendorProperty::Order->value => $order],
                ),
            );
        }
    }
}
