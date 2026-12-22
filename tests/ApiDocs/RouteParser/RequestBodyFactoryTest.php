<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use RuntimeException;

final class RequestBodyFactoryTest extends TestCase {
    public function test_prevents_multiple_input_params(): void {
        $method = new ReflectionClass(TwoInputParamsController::class)->getMethod('__invoke');
        $sut = new RequestBodyFactory();
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessageIs(
            sprintf(
                'Multiple input params not supported for route: %s',
                TwoInputParamsController::class,
            ),
        );

        $sut->create($method);
    }

    public function test_ignores_input_params_tagged_with_an_attribute(): void {
        $method = new ReflectionClass(TwoInputParamsControllerWithOneIgnored::class)->getMethod('__invoke');
        $sut = new RequestBodyFactory();
        $sut->create($method);
        $this->expectNotToPerformAssertions();
    }
}
