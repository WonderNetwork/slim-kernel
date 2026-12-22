<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use ReflectionAttribute;
use ReflectionParameter;
use WonderNetwork\SlimKernel\Http\Serializer\Payload;
use WonderNetwork\SlimKernel\Http\Serializer\PayloadSource;
use function WonderNetwork\SlimKernel\Collection\collection;

final readonly class HasPayloadAttribute {
    public static function request(): self {
        return new self(PayloadSource::Post);
    }

    public static function query(): self {
        return new self(PayloadSource::Get);
    }

    private function __construct(private PayloadSource $source) {
    }

    public function __invoke(ReflectionParameter $parameter): bool {
        return collection($parameter->getAttributes(Payload::class))
            ->map(static fn (ReflectionAttribute $attribute) => $attribute->newInstance())
            ->filter(fn (Payload $payload) => $payload->source === $this->source)
            ->isNotEmpty();
    }
}
