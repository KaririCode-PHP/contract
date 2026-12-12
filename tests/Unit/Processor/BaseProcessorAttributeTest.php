<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Processor;

use KaririCode\Contract\Processor\Attribute\BaseProcessorAttribute;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BaseProcessorAttributeTest extends TestCase
{
    #[Test]
    public function nullAndFalseProcessorsAreDroppedAndTheRestKeepTheirKeys(): void
    {
        $attribute = self::attribute([
            'trim' => true,
            'disabled' => false,
            'missing' => null,
            'length' => ['max' => 10],
            'zero' => 0,
            'empty' => '',
        ]);

        self::assertSame(
            ['trim' => true, 'length' => ['max' => 10], 'zero' => 0, 'empty' => ''],
            $attribute->getProcessors(),
        );
    }

    #[Test]
    public function aMessageIsFoundByProcessorName(): void
    {
        $attribute = self::attribute(['required' => true], ['required' => 'This field is required.']);

        self::assertSame('This field is required.', $attribute->getMessage('required'));
        self::assertNull($attribute->getMessage('email'));
    }

    #[Test]
    public function withoutMessagesEveryLookupIsNull(): void
    {
        $attribute = self::attribute(['required' => true]);

        self::assertNull($attribute->getMessage('required'));
    }

    /**
     * @param array<string, mixed>       $processors
     * @param array<string, string>|null $messages
     */
    private static function attribute(array $processors, ?array $messages = null): BaseProcessorAttribute
    {
        return new class ($processors, $messages) extends BaseProcessorAttribute {};
    }
}
