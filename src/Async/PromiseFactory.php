<?php

declare(strict_types=1);

namespace KaririCode\Contract\Async;

use Throwable;

/**
 * Makes promises already settled, the first link of a chain: Algorithm 2 of
 * ARFA 1.3 starts its pipeline from a promise resolved with the initial
 * state, and a step that recovers from an error answers with one. The
 * promises it makes run their handlers on the implementation's event loop.
 *
 * Preconditions: resolved() of a promise adopts it, so the result settles
 * as that promise does; rejected() never fulfills.
 *
 * Thread-safety: as the implementation's event loop; one factory per loop.
 *
 * Side effects: none; a handler registered on what it returns runs on the
 * loop.
 *
 * Example:
 *
 *     $chain = $promises->resolved($state);
 *     foreach ($stages as $stage) {
 *         $chain = $chain->then($stage);
 *     }
 *
 * Runnable example (with a test fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Unit\Async\Fixture\TaskQueue;
 * use KaririCode\Contract\Tests\Unit\Async\Fixture\QueuedPromiseFactory;
 *
 * $tasks = new TaskQueue();
 * $factory = new QueuedPromiseFactory($tasks);
 * $seen = new ArrayObject();
 * $factory->resolved(21)->then(static function (int $value) use ($seen): void {
 *     $seen[] = $value * 2;
 * });
 * assert($seen->getArrayCopy() === []);
 * $tasks->run();
 * assert($seen->getArrayCopy() === [42]);
 * ```
 *
 * References: ADR-013; ARFA 1.3 §4.3 (Algorithm 2) and §6.3.
 * kariricode/async implements it.
 *
 * @api
 * @see https://promisesaplus.com/
 */
interface PromiseFactory
{
    /**
     * A promise fulfilled with the value, or settled as the value when it is a promise.
     *
     * @template T
     *
     * @param T|Promise<T> $value
     *
     * @return Promise<T>
     */
    public function resolved(mixed $value): Promise;

    /**
     * A promise rejected with the reason.
     *
     * @return Promise<never>
     */
    public function rejected(Throwable $reason): Promise;
}
