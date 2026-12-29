<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Behavioral;

/**
 * Changes the settings of a logger from an array, such as a section of the
 * application's configuration.
 * Configuration settings can affect the behavior of logging.
 * Preconditions: Supply option keys and values supported by the implementation.
 * Thread-safety: Do not reconfigure concurrent logging unless the implementation supports it.
 * Side effects: configure() changes logger state or behavior.
 * Example: `$logger->configure($options);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * $logger = new LoggerFixture();
 * $logger->configure(['name' => 'demo']);
 * assert($logger->getConfig()->message === 'demo');
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  Logging
 * @deprecated 2.18.0 Use ChannelConfig, ConfiguratorBridge and ConfigProvider; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface LoggerConfigurable
{
    /**
     * Configures the logger.
     *
     * @param array<array-key, mixed> $config the logger's settings
     */
    public function configure(array $config): void;
}
