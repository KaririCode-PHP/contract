<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging;

use KaririCode\Contract\Logging\Structural\FormatterAware;
use KaririCode\Contract\Logging\Structural\HandlerAware;
use KaririCode\Contract\Logging\Structural\ProcessorAware;

/**
 * A logger whose handlers, processors and formatter are added after it is built.
 * Preconditions: Use compatible collaborators; this deprecated type is retained until 3.0.0.
 * Thread-safety: Coordinate configuration changes with concurrent logging.
 * Side effects: Adding or setting collaborators changes configuration; logging can write to sinks.
 * Example: `$logger = $logger->addHandler($handlerAware);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LegacyLoggerFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * $logger = new LegacyLoggerFixture();
 * $handlers = new LoggerFixture();
 * assert($logger->addHandler($handlers) === $logger);
 * assert($logger->extensions === [$handlers]);
 * ```
 *
 * References: Contract ADR-014 and ADR-009 (rename at 3.0.0).
 * @category  Logging
 * @deprecated 2.17.0 Renamed ExtendedLogger in 3.0.0, the one capability contract that still carried the Interface suffix (Specification 4.8.0, E-088; ADR-014).
 * @api
 * @see       https://kariricode.org/
 */
interface LoggerExtendedInterface extends Logger
{
    /**
     * Adds a new handler to the logger.
     */
    public function addHandler(HandlerAware $handler): self;

    /**
     * Adds a new processor to the logger.
     */
    public function addProcessor(ProcessorAware $processor): self;

    /**
     * Sets a formatter for the logger.
     */
    public function setFormatter(FormatterAware $formatter): self;

    /**
     * Gets the name of the logger.
     */
    public function getName(): string;
}
