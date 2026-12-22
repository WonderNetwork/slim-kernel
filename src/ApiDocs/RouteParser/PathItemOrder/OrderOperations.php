<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser\PathItemOrder;

use OpenApi\Spec\Operation;
use WonderNetwork\SlimKernel\Accessor\ArrayAccessor;
use WonderNetwork\SlimKernel\ApiDocs\VendorProperty;

final readonly class OrderOperations {
    public function __invoke(Operation $alpha, Operation $bravo): int {
        return $this->order($alpha) <=> $this->order($bravo);
    }

    private function order(Operation $operation): int {
        return ArrayAccessor::of($operation->x)->int(VendorProperty::Order->value);
    }
}
