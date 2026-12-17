<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Inherited\Processor;

use KaririCode\Contract\Processor\ProcessingResult;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class ProcessingResultTest extends TestCase
{
    private ProcessingResult|MockObject $processingResultMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->processingResultMock = $this->createMock(ProcessingResult::class);
    }

    #[Test]
    public function addErrorTakesAPropertyAKeyAndAMessage(): void
    {
        $this->processingResultMock->expects($this->once())
            ->method('addError')
            ->with('property', 'error_key', 'error message');

        $this->processingResultMock->addError('property', 'error_key', 'error message');
    }

    #[Test]
    public function setProcessedDataTakesAPropertyAndAValue(): void
    {
        $this->processingResultMock->expects($this->once())
            ->method('setProcessedData')
            ->with('property', 'value');

        $this->processingResultMock->setProcessedData('property', 'value');
    }

    #[Test]
    public function hasErrorsTellsWhetherAnErrorWasAdded(): void
    {
        $this->processingResultMock->expects($this->once())
            ->method('hasErrors')
            ->willReturn(true);

        $this->assertTrue($this->processingResultMock->hasErrors());
    }

    #[Test]
    public function getErrorsReturnsTheErrorsByProperty(): void
    {
        $expectedErrors = [
            'property' => [
                [
                    'errorKey' => 'error_key',
                    'message' => 'error message',
                ],
            ],
        ];

        $this->processingResultMock->expects($this->once())
            ->method('getErrors')
            ->willReturn($expectedErrors);

        $this->assertSame($expectedErrors, $this->processingResultMock->getErrors());
    }

    #[Test]
    public function getProcessedDataReturnsTheDataByProperty(): void
    {
        $expectedData = [
            'property' => 'processed value',
        ];

        $this->processingResultMock->expects($this->once())
            ->method('getProcessedData')
            ->willReturn($expectedData);

        $this->assertSame($expectedData, $this->processingResultMock->getProcessedData());
    }

    #[Test]
    public function toArrayReturnsTheValidityTheErrorsAndTheData(): void
    {
        $expectedArray = [
            'isValid' => false,
            'errors' => [
                'property' => [
                    [
                        'errorKey' => 'error_key',
                        'message' => 'error message',
                    ],
                ],
            ],
            'processedData' => [
                'property' => 'processed value',
            ],
        ];

        $this->processingResultMock->expects($this->once())
            ->method('toArray')
            ->willReturn($expectedArray);

        $this->assertSame($expectedArray, $this->processingResultMock->toArray());
    }

    #[Test]
    public function clearTakesNoArgument(): void
    {
        $this->processingResultMock->expects($this->once())
            ->method('clear');

        $this->processingResultMock->clear();
    }
}
