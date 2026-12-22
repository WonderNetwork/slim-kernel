<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\RouteParser;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use WonderNetwork\SlimKernel\ApiDocs\RouteParser\Resources\HasPathItemTags;

final class ControllerTagsExtractorTest extends TestCase {
    public function testGetTagsWhenDefined(): void {
        $sut = new ControllerTagsExtractor();

        $actual = $sut->getTags(new ReflectionClass(HasPathItemTags::class), 'none');

        self::assertSame(['alpha', 'bravo'], $actual);
    }

    public function testGetTagsFallback(): void {
        $sut = new ControllerTagsExtractor();
        $actual = $sut->getTags(new ReflectionClass($this), 'none');

        self::assertSame(['none'], $actual);
    }
}
