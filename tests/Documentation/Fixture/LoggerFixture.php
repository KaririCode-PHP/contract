<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\ImmutableValue;
use KaririCode\Contract\Logging\Behavioral\Configurable;
use KaririCode\Contract\Logging\Behavioral\LoggerConfigurable;
use KaririCode\Contract\Logging\Logger;
use KaririCode\Contract\Logging\LoggingManager;
use KaririCode\Contract\Logging\LogHandler;
use KaririCode\Contract\Logging\LogLevel;
use KaririCode\Contract\Logging\LogProcessor;
use KaririCode\Contract\Logging\Structural\FormatterAware;
use KaririCode\Contract\Logging\Structural\HandlerAware;
use KaririCode\Contract\Logging\Structural\ProcessorAware;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class LoggerFixture implements Logger, LoggingManager, LoggerConfigurable
{
    /** @var list<string> */
    public array $messages = [];
    #[\Override]
    public function getName(): string
    {
        return 'demo';
    }
    #[\Override]
    public function log(LogLevel $level, string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    #[\Override]
    public function debug(string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    #[\Override]
    public function info(string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    #[\Override]
    public function notice(string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    #[\Override]
    public function warning(string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    #[\Override]
    public function error(string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    #[\Override]
    public function critical(string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    #[\Override]
    public function alert(string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    #[\Override]
    public function emergency(string|\Stringable $message, array $context = []): void
    {
        $this->messages[] = (string) $message;
    }
    /** @var list<LogHandler> */
    private array $handlers = [];
    /** @var list<LogProcessor> */
    private array $processors = [];
    private ImmutableValue $formatter;
    private ImmutableValue $config;
    private array $context = [];
    public function __construct()
    {
        $this->formatter = new RecordFixture();
        $this->config = new RecordFixture();
    }
    #[\Override]
    public function addHandler(LogHandler $handler, ?LogLevel $level = null): HandlerAware
    {
        $this->handlers[] = $handler;
        return $this;
    }
    #[\Override]
    public function pushHandler(LogHandler $handler): HandlerAware
    {
        array_unshift($this->handlers, $handler);
        return $this;
    }
    #[\Override]
    public function popHandler(): ?LogHandler
    {
        return array_shift($this->handlers);
    }
    #[\Override]
    public function getHandlers(): array
    {
        return $this->handlers;
    }
    #[\Override]
    public function addProcessor(LogProcessor $processor): ProcessorAware
    {
        $this->processors[] = $processor;
        return $this;
    }
    #[\Override]
    public function getProcessors(): array
    {
        return $this->processors;
    }
    #[\Override]
    public function setFormatter(ImmutableValue $formatter): FormatterAware
    {
        $this->formatter = $formatter;
        return $this;
    }
    #[\Override]
    public function getFormatter(): ImmutableValue
    {
        return $this->formatter;
    }
    #[\Override]
    public function getConfig(): ImmutableValue
    {
        return $this->config;
    }
    #[\Override]
    public function setConfig(ImmutableValue $config): Configurable
    {
        $this->config = $config;
        return $this;
    }
    #[\Override]
    public function configure(array $config): void
    {
        $message = $config['name'] ?? '';
        if (!is_string($message)) {
            throw new \InvalidArgumentException();
        } $this->config = new RecordFixture($message);
    }
    #[\Override]
    public function withContext(array $context): self
    {
        $copy = clone $this;
        $copy->context = [...$this->context, ...$context];
        return $copy;
    }
    #[\Override]
    public function getContext(): array
    {
        return $this->context;
    }
}
