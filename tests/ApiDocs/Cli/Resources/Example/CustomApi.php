<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli\Resources\Example;

use Attribute;
use OpenApi\Spec\PathItem;
use WonderNetwork\SlimKernel\ApiDocs\VendorProperty;

#[Attribute(Attribute::TARGET_CLASS)]
final class CustomApi extends PathItem {
    public function __construct() {
        parent::__construct(x: [VendorProperty::Order->value => 150]);
    }
}
