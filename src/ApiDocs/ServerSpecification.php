<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs;

use OpenApi\Spec as OA;
use OpenApi\Specification;
use function WonderNetwork\SlimKernel\Collection\map;

final readonly class ServerSpecification implements WithSpecification {
    /**
     * @param list<string> $servers
     */
    public function __construct(private array $servers) {
    }

    public function __invoke(Specification $specification): void {
        $specification->add(
            ...
            map(
                $this->servers,
                static fn (string $url) => new OA\Server(url: $url),
            ),
        );
    }
}
