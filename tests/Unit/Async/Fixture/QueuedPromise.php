<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Async\Fixture;

use KaririCode\Contract\Async\Promise;
use Throwable;

/**
 * A Promises/A+ promise over a TaskQueue: it settles once, its handlers run
 * on the queue, and a promise a handler returns is adopted.
 *
 * Example: `$promise = new QueuedPromise($tasks); $promise->resolve(42);`
 *
 * @template TValue
 * @implements Promise<TValue>
 */
final class QueuedPromise implements Promise
{
    private bool $settled = false;

    private bool $fulfilled = false;

    private mixed $outcome = null;

    /** @var list<array{?callable, ?callable, self<mixed>}> */
    private array $waiting = [];

    public function __construct(private readonly TaskQueue $tasks) {}

    public function resolve(mixed $value): void
    {
        if ($this->settled) {
            return;
        }

        if ($value instanceof Promise) {
            $value->then(fn(mixed $adopted): null => $this->resolve($adopted), fn(Throwable $error): null => $this->reject($error));

            return;
        }

        $this->settle(fulfilled: true, outcome: $value);
    }

    public function reject(Throwable $reason): void
    {
        if (!$this->settled) {
            $this->settle(fulfilled: false, outcome: $reason);
        }
    }

    #[\Override]
    public function then(?callable $onFulfilled = null, ?callable $onRejected = null): Promise
    {
        $next = new self($this->tasks);
        $this->waiting[] = [$onFulfilled, $onRejected, $next];

        if ($this->settled) {
            $this->flush();
        }

        return $next;
    }

    private function settle(bool $fulfilled, mixed $outcome): void
    {
        $this->settled = true;
        $this->fulfilled = $fulfilled;
        $this->outcome = $outcome;
        $this->flush();
    }

    private function flush(): void
    {
        foreach ($this->waiting as [$onFulfilled, $onRejected, $next]) {
            $this->tasks->defer(function () use ($onFulfilled, $onRejected, $next): void {
                $handler = $this->fulfilled ? $onFulfilled : $onRejected;

                if ($handler === null) {
                    $this->fulfilled ? $next->resolve($this->outcome) : $next->reject($this->outcome);

                    return;
                }

                try {
                    $next->resolve($handler($this->outcome));
                } catch (Throwable $error) {
                    $next->reject($error);
                }
            });
        }

        $this->waiting = [];
    }
}
