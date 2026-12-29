<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Structural;

use KaririCode\Contract\Logging\LogHandler;
use KaririCode\Contract\Logging\LogLevel;

/**
 * Lets an application choose where a logger's records go: files, streams,
 * remote services, one handler for each.
 * Handlers are responsible for processing log records.
 * Preconditions: Use a handler and optional level accepted by the logger.
 * Thread-safety: Coordinate concurrent configuration and logging.
 * Side effects: Adding, pushing and popping change handlers; getHandlers() reads them.
 * Example: `$logger = $logger->addHandler($handler);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\HandlerFixture;
 *
 * $logger = new LoggerFixture();
 * $handler = new HandlerFixture();
 * $logger->addHandler($handler);
 * assert($logger->getHandlers() === [$handler]);
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  Logging
 * @deprecated 2.18.0 Use immutable ChannelConfig and logging-owned Handler; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface HandlerAware
{
    /**
     * Adds a log handler to the logger.
     *
     * @param LogHandler $handler the log handler instance
     * @param LogLevel|null $level the logging level for the handler (optional)
     *
     * @return self returns the instance for method chaining
     */
    public function addHandler(LogHandler $handler, ?LogLevel $level = null): HandlerAware;

    /**
     * Pushes a log handler onto the stack.
     *
     * @param LogHandler $handler the log handler instance
     *
     * @return self returns the instance for method chaining
     */
    public function pushHandler(LogHandler $handler): HandlerAware;

    /**
     * Pops a log handler from the stack.
     *
     * @return LogHandler|null the log handler instance or null if the stack is empty
     */
    public function popHandler(): ?LogHandler;

    /**
     * Retrieves all log handlers.
     *
     * @return LogHandler[] an array of log handler instances
     */
    public function getHandlers(): array;
}
