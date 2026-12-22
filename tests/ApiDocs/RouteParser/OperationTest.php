<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec\HttpMethod;
use PHPUnit\Framework\TestCase;
use Slim\CallableResolver;
use Slim\Psr7\Factory\ResponseFactory;
use Slim\Routing\Route;

final class OperationTest extends TestCase {
    public function testFromNamedRoute(): void {
        $route = new Route(
            methods: ['GET', 'POST'],
            pattern: '/',
            callable: fn () => null,
            responseFactory: new ResponseFactory(),
            callableResolver: new CallableResolver(),
        )->setName('api_v0_me');

        $actual = iterator_to_array(Operation::fromRoute($route));

        self::assertCount(2, $actual);
        self::assertSame('api_v0_me_get', $actual[0]->id);
        self::assertSame(HttpMethod::Get, $actual[0]->method);
        self::assertSame('api_v0_me_post', $actual[1]->id);
        self::assertSame(HttpMethod::Post, $actual[1]->method);
    }

    public function testFromAnonymousRoute(): void {
        $route = new Route(
            methods: ['GET', 'POST'],
            pattern: '/api/{name}/foo',
            callable: fn () => null,
            responseFactory: new ResponseFactory(),
            callableResolver: new CallableResolver(),
        );

        $actual = iterator_to_array(Operation::fromRoute($route));

        self::assertCount(2, $actual);
        self::assertSame('Get Api Name Foo', $actual[0]->id);
        self::assertSame(HttpMethod::Get, $actual[0]->method);
        self::assertSame('Post Api Name Foo', $actual[1]->id);
        self::assertSame(HttpMethod::Post, $actual[1]->method);
    }
}
