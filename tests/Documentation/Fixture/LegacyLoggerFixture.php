<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Logging\LoggerExtendedInterface;
use KaririCode\Contract\Logging\LogLevel;
use KaririCode\Contract\Logging\Structural\FormatterAware;
use KaririCode\Contract\Logging\Structural\HandlerAware;
use KaririCode\Contract\Logging\Structural\ProcessorAware;

/** Fixture of the separately deprecated logger capability; not the production logger. */
final class LegacyLoggerFixture implements LoggerExtendedInterface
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
    /** @var list<object> */
    public array $extensions = [];
    #[\Override]
    public function addHandler(HandlerAware $handler): self
    {
        $this->extensions[] = $handler;
        return $this;
    }
    #[\Override]
    public function addProcessor(ProcessorAware $processor): self
    {
        $this->extensions[] = $processor;
        return $this;
    }
    #[\Override]
    public function setFormatter(FormatterAware $formatter): self
    {
        $this->extensions[] = $formatter;
        return $this;
    }
}
