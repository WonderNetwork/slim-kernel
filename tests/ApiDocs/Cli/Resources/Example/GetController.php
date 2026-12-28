<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli\Resources\Example;

use OpenApi\Spec as OA;

#[
    CustomApi,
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
