<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Behavioral;

use KaririCode\Contract\Logging\LogLevel;
use Psr\Log\LoggerInterface;

/**
 * Writes application events by severity, from debug to emergency, with one
 * method for each level.
 * Implementers can log messages at different severity levels.
 * Preconditions: Supply a message/context suitable for the application's policy and avoid credentials.
 * Thread-safety: Sink ordering and thread-safety belong to the implementation.
 * Side effects: Logging operations may write to a configured sink.
 * Example: `$logger->info('Processing completed', ['count' => 2]);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * $logger = new LoggerFixture();
 * $logger->info('Worker started');
 * assert($logger->messages === ['Worker started']);
 * ```
 *
 * References: Contract ADR-002; PSR-3 logging vocabulary; Specification §23.6.
 * @category  Logging
 * @deprecated 2.18.0 Use PSR-3 LoggerInterface; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface Loggable
{
    /**
     * Logs with an arbitrary level.
     *
     * @param LogLevel $level the log level
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     *
     */
    public function log(LogLevel $level, string|\Stringable $message, array $context = []): void;

    /**
     * Logs a debug message.
     *
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     */
    public function debug(string|\Stringable $message, array $context = []): void;

    /**
     * Logs an info message.
     *
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     */
    public function info(string|\Stringable $message, array $context = []): void;

    /**
     * Logs a notice message.
     *
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     */
    public function notice(string|\Stringable $message, array $context = []): void;

    /**
     * Logs a warning message.
     *
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     */
    public function warning(string|\Stringable $message, array $context = []): void;

    /**
     * Logs an error message.
     *
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     */
    public function error(string|\Stringable $message, array $context = []): void;

    /**
     * Logs a critical message.
     *
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     */
    public function critical(string|\Stringable $message, array $context = []): void;

    /**
     * Logs an alert message.
     *
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     */
    public function alert(string|\Stringable $message, array $context = []): void;

    /**
     * Logs an emergency message.
     *
     * @param string|\Stringable $message the log message
     * @param array<array-key, mixed> $context additional context for the log message
     */
    public function emergency(string|\Stringable $message, array $context = []): void;
}
