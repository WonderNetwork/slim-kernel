<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli\Resources\Example;

use OpenApi\Spec as OA;
use WonderNetwork\SlimKernel\ApiDocs\VendorProperty;

#[
    OA\PathItem(x: [VendorProperty::Order->value => 150]),
    OA\Response(
        response: 200,
        description: '',
        content: new OA\MediaType\Json(),
    ),
]
final readonly class GetController {
    public function __invoke(): void {
    }
}
