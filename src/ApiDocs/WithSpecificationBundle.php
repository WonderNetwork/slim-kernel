<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Specification;
use RuntimeException;
use function WonderNetwork\SlimKernel\Collection\filter;

final readonly class WithSpecificationBundle implements WithSpecification {
    public static function of(WithSpecification ...$withSpecification): self {
        return new self(array_values($withSpecification));
    }

    /**
     * @param list<WithSpecification> $handlers
     */
    private function __construct(public array $handlers) {
    }

    public function __invoke(Specification $specification): void {
        foreach ($this->handlers as $handler) {
            $handler($specification);
        }
    }

    public function append(WithSpecification $handler): self {
        return new self([...$this->handlers, $handler]);
    }

    /**
     * @param class-string<WithSpecification> $handlerClass
     */
    public function after(string $handlerClass, WithSpecification $handler): self {
        $handlers = $this->handlers;

        $index = array_find_key($handlers, static fn ($handler) => $handler instanceof $handlerClass);

        if (null === $index) {
            throw new RuntimeException("There is no handler implementing $handlerClass");
        }

        array_splice($handlers, $index + 1, 0, [$handler]);

        return new self($handlers);
    }

    public function replace(string $handlerClass, WithSpecification $handler): self {
        $handlers = $this->handlers;

        $index = array_find_key($handlers, static fn ($handler) => $handler instanceof $handlerClass);

        if (null === $index) {
            throw new RuntimeException("There is no handler implementing $handlerClass");
        }

        array_splice($handlers, $index, 1, [$handler]);

        return new self($handlers);
    }

    public function prepend(WithSpecification $handler): self {
        return new self([$handler, ...$this->handlers]);
    }

    /**
     * @param class-string<WithSpecification> $handlerClass
     */
    public function without(string $handlerClass): self {
        $handlers = filter(
            $this->handlers,
            static fn ($handler) => false === $handler instanceof $handlerClass,
        );

        return new self(array_values($handlers));
    }
}
