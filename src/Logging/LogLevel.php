<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging;

/**
 * Describes the textual and numeric representations of log severity.
 * Defines the contract for log levels.
 * Log levels indicate the severity or importance of a log record.
 * Preconditions: Interpret level values according to the logger's ordering conventions.
 * Thread-safety: The port exposes queries; share values according to implementation immutability.
 * Side effects: Declared methods read severity metadata.
 * Example: `$severity = $level->getLevel();`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LevelFixture;
 *
 * $level = new LevelFixture();
 * assert($level->getLevel() === 'info');
 * assert($level->getValue() === 200);
 * ```
 *
 * References: Contract ADR-002; PSR-3 severity vocabulary.
 * @category  Logging
 * @deprecated 2.18.0 Use Logging-owned LogLevel enum; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface LogLevel
{
    /**
     * Gets the log level as a string.
     *
     * @return string the log level
     */
    public function getLevel(): string;

    /**
     * Gets the color level as a string.
     *
     * @return string the color level
     */
    public function getColor(): string;

    /**
     * Gets the log level as a int level.
     *
     * @return int the log level
     */
    public function getValue(): int;
}
