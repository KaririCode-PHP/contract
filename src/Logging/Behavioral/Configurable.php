<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Behavioral;

use KaririCode\Contract\ImmutableValue;

/**
 * Gives a logger its settings as one immutable value, and reads them back.
 * Configuration settings can affect the behavior of logging.
 * Obs.:
 * ```
 * class LoggerConfig implements ImmutableValue {
 *     // Implementation details
 * }
 * ```
 * Preconditions: Pass an immutable configuration value accepted by the implementation.
 * Thread-safety: Coordinate configuration replacement with concurrent logging.
 * Side effects: setConfig() supplies changed configuration; getConfig() reads it.
 * Example: `$logger = $logger->setConfig($config);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\RecordFixture;
 *
 * $logger = new LoggerFixture();
 * $config = new RecordFixture('config');
 * $logger->setConfig($config);
 * assert($logger->getConfig() === $config);
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  Logging
 * @deprecated 2.18.0 Use ChannelConfig, ConfiguratorBridge and ConfigProvider; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface Configurable
{
    /**
     * Retrieves the current configuration.
     *
     * @return ImmutableValue the current configuration object
     */
    public function getConfig(): ImmutableValue;

    /**
     * Sets a new configuration.
     *
     * @param ImmutableValue $config the new configuration object
     *
     * @return Configurable the current instance for method chaining
     */
    public function setConfig(ImmutableValue $config): Configurable;
}
