<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli\Resources\Example;

use OpenApi\Spec as OA;

#[OA\Schema]
final class ResourceQuery {
    #[OA\Property]
    public string $alpha;

    #[OA\Property]
    public int $bravo;
}
