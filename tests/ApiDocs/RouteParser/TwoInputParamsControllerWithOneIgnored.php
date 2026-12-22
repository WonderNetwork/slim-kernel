<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use stdClass;
use WonderNetwork\SlimKernel\ApiDocs\Attributes\IgnoreInputParamDocs;
use WonderNetwork\SlimKernel\Http\Serializer\Payload;

final readonly class TwoInputParamsControllerWithOneIgnored {
    public function __invoke(
        #[Payload] stdClass $foo,
        #[Payload, IgnoreInputParamDocs] stdClass $bar,
    ): void {
    }
}
