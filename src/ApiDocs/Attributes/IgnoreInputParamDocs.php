<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PARAMETER)]
final readonly class IgnoreInputParamDocs {
}
