<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli\Resources\Example;

use OpenApi\Spec as OA;

#[
    OA\Response(
        response: 200,
        description: '',
        content: new OA\MediaType\Json(
            ref: UnreferencedOutput::class,
        ),
        component: "200",
    ),
    OA\Schema(
        type: "object",
        component: "InlineSchema",
    )
]
final readonly class UnreferencedController {
}
