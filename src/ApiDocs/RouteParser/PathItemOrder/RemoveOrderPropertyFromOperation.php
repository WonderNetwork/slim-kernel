<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser\PathItemOrder;

use OpenApi\Spec\Operation;
use WonderNetwork\SlimKernel\ApiDocs\VendorProperty;

final readonly class RemoveOrderPropertyFromOperation {
    public function __invoke(Operation $operation): Operation {
        unset($operation->x[VendorProperty::Order->value]);

        return $operation;
    }
}
