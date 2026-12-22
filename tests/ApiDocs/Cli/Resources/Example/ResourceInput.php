<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli\Resources\Example;

use OpenApi\Spec as OA;

#[OA\Schema]
final class ResourceInput {
    #[OA\Property]
    public string $name;

    #[OA\Property]
    public ResourceType $type;
}
