<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use stdClass;
use WonderNetwork\SlimKernel\Http\Serializer\Payload;

final readonly class TwoInputParamsController {
    public function __invoke(
        #[Payload] stdClass $foo,
        #[Payload] stdClass $bar,
    ): void {
    }
}
