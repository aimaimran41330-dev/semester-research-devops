<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class HealthRouteTest extends TestCase
{
    public function testEntrypointExistsAndHasValidSyntax(): void
    {
        $file = __DIR__ . '/../public/index.php';
        $this->assertFileExists($file);

        $output = [];
        $code = 0;
        exec('php -l ' . escapeshellarg($file), $output, $code);
        $this->assertSame(0, $code, implode("\n", $output));
    }
}
