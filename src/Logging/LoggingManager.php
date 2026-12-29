<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging;

use KaririCode\Contract\Logging\Behavioral\Configurable;
use KaririCode\Contract\Logging\Behavioral\Loggable;
use KaririCode\Contract\Logging\Structural\ContextAware;
use KaririCode\Contract\Logging\Structural\FormatterAware;
use KaririCode\Contract\Logging\Structural\HandlerAware;
use KaririCode\Contract\Logging\Structural\ProcessorAware;

/**
 * Composes legacy logging, context, handler and formatter capabilities.
 * Combines various logging functionalities, including logging methods, handler management,
 * processor management, formatter management, context management, and configuration.
 * This interface serves as a comprehensive manager for all aspects of logging.
 * Preconditions: Use collaborators supported by the implementing logger.
 * Thread-safety: Composition and concurrent logging depend on its synchronization policy.
 * Side effects: Inherited methods can change configuration and write logs.
 * Example: `$name = $logger->getName();`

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
 * References: Contract ADR-002 and ADR-009.
 * @category  Logging
 * @deprecated 2.18.0 Use ChannelRegistry and LoggerFactory; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface LoggingManager extends
    Loggable,
    HandlerAware,
    ProcessorAware,
    FormatterAware,
    ContextAware,
    Configurable
{
    /**
     * Gets the name of the logger.
     *
     * @return string the name of the logger
     */
    public function getName(): string;
}
