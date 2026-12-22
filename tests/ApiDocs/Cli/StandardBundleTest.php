<?php

declare(strict_types=1);

namespace WonderNetwork\SlimKernel\ApiDocs\Cli;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use WonderNetwork\SlimKernel\SnapshotAssertion;
use function WonderNetwork\SlimKernel\Collection\map;

final class StandardBundleTest extends TestCase {
    #[DataProvider('data')]
    public function test(string $directory): void {
        $output = "$directory/snapshot.actual.snapshot.json";

        $input = new ArrayInput([
            '--title' => "WonderNetwork",
            '--api-version' => "1.2.3",
            '--security-scheme' => "api",
            '--server' => ['https://example.com'],
            '--data-transfer' => [$directory],
            '--routes' => ["$directory/routes.php"],
            '--output' => $output,
        ]);

        $sut = new GenerateApiDocsCommand(new StandardBundle());
        $sut->run($input, new NullOutput());
        restore_error_handler();

        SnapshotAssertion::assertSnapshot(
            snapshotPath: "$directory/snapshot.json",
            actual: file_get_contents($output),
        );
    }

    /**
     * @return iterable<mixed[]>
     */
    public static function data(): iterable {
        return map(glob(__DIR__.'/Resources/*') ?: [], fn ($file) => [$file]);
    }
}
