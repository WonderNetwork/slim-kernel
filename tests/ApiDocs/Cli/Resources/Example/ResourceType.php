<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli\Resources\Example;

enum ResourceType: string {
    case Standard = 'standard';
    case Extended = 'extended';
}
