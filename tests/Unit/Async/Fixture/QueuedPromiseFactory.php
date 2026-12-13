<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Async\Fixture;

use KaririCode\Contract\Async\Promise;
use KaririCode\Contract\Async\PromiseFactory;
use Throwable;

/**
 * Makes settled QueuedPromises on one TaskQueue.
 *
 * Example: `(new QueuedPromiseFactory($tasks))->resolved(42)`
 */
final readonly class QueuedPromiseFactory implements PromiseFactory
{
    public function __construct(private TaskQueue $tasks) {}

    #[\Override]
    public function resolved(mixed $value): Promise
    {
        $promise = new QueuedPromise($this->tasks);
        $promise->resolve($value);

        return $promise;
    }

    #[\Override]
    public function rejected(Throwable $reason): Promise
    {
        $promise = new QueuedPromise($this->tasks);
        $promise->reject($reason);

        return $promise;
    }
}
