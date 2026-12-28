<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use OpenApi\Spec\PathItem;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use WonderNetwork\SlimKernel\ApiDocs\RouteParser\Resources\HasPathItemTags;

final class ControllerPathItemExtractorTest extends TestCase {
    public function testGetTagsWhenDefined(): void {
        $sut = new ControllerPathItemExtractor();

        $actual = $sut->getPathItem(new ReflectionClass(HasPathItemTags::class));

        self::assertEquals(new PathItem(tags: ['alpha', 'bravo']), $actual);
    }

    public function testGetTagsFallback(): void {
        $sut = new ControllerPathItemExtractor();
        $actual = $sut->getPathItem(new ReflectionClass($this));

        self::assertEquals(new PathItem(), $actual);
    }
}
