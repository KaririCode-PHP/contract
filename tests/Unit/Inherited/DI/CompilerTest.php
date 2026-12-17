<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\DI;

use KaririCode\Contract\DI\Compiler;
use KaririCode\Contract\DI\Container;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CompilerTest extends TestCase
{
    private Compiler|MockObject $compiler;
    private Container|MockObject $container;

    protected function setUp(): void
    {
        $this->compiler = $this->createMock(Compiler::class);
        $this->container = $this->createMock(Container::class);
    }

    #[Test]
    public function compileReturnsTheCompiledContainer(): void
    {
        $compiledContainer = $this->createMock(Container::class);

        $this->compiler->expects($this->once())
            ->method('compile')
            ->with($this->container)
            ->willReturn($compiledContainer);

        $result = $this->compiler->compile($this->container);

        $this->assertInstanceOf(Container::class, $result);
        $this->assertSame($compiledContainer, $result);
    }

    #[Test]
    public function writeToFileTakesTheTargetPath(): void
    {
        $path = '/path/to/compiled/container.php';

        $this->compiler->expects($this->once())
            ->method('writeToFile')
            ->with($path);

        $this->compiler->writeToFile($path);
    }

    #[Test]
    public function loadFromFileReturnsTheContainerCompiledAtAPath(): void
    {
        $path = '/path/to/compiled/container.php';
        $loadedContainer = $this->createMock(Container::class);

        $this->compiler->expects($this->once())
            ->method('loadFromFile')
            ->with($path)
            ->willReturn($loadedContainer);

        $result = $this->compiler->loadFromFile($path);

        $this->assertInstanceOf(Container::class, $result);
        $this->assertSame($loadedContainer, $result);
    }

    #[Test]
    public function compilesBeforeWritingToAFile(): void
    {
        $compiledContainer = $this->createMock(Container::class);
        $path = '/path/to/compiled/container.php';

        // Records the order of the calls
        $callOrder = [];

        $this->compiler->expects($this->once())
            ->method('compile')
            ->with($this->container)
            ->willReturnCallback(function () use ($compiledContainer, &$callOrder) {
                $callOrder[] = 'compile';

                return $compiledContainer;
            });

        $this->compiler->expects($this->once())
            ->method('writeToFile')
            ->with($path)
            ->willReturnCallback(function () use (&$callOrder) {
                $callOrder[] = 'writeToFile';
            });

        $result = $this->compiler->compile($this->container);
        $this->compiler->writeToFile($path);

        // The methods ran in the expected order
        $this->assertEquals(['compile', 'writeToFile'], $callOrder);
        $this->assertSame($compiledContainer, $result);
    }
}
