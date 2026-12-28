<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli\Resources\Example;

use OpenApi\Spec as OA;
use WonderNetwork\SlimKernel\ApiDocs\VendorProperty;
use WonderNetwork\SlimKernel\Http\Serializer\Payload;
use WonderNetwork\SlimKernel\Http\Serializer\PayloadSource;

#[
    OA\PathItem(
        description: "Takes payload to create resource",
        tags: ['alpha'],
        security: [new OA\Security\Requirement(scopes: ['bravo'])],
        x: [VendorProperty::Order->value => 100],
    ),
    OA\Response(
        response: 201,
        description: "Resource created",
        content: new OA\MediaType\Json(ref: ResourceOutput::class),
        component: '201',
    ),
]
final readonly class PostController {
    public function __invoke(
        ResourceType $type,
        #[Payload] ResourceInput $requestBody,
        #[Payload(source: PayloadSource::Get)] ResourceQuery $query,
    ): void {
    }
}
