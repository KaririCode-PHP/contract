<?php

declare(strict_types=1);

namespace KaririCode\Contract\Async;

/**
 * The eventual result of an asynchronous operation: pending, then
 * fulfilled with a value or rejected with a Throwable, once. It is the port
 * through which a package that may not require kariricode/async composes
 * asynchronous work, as the pipeline of ARFA 1.3's Reactive level does
 * (Algorithm 2): then() chains a new promise, a handler that returns a
 * promise is adopted, and an error propagates down the chain until a
 * rejection handler recovers it (Promises/A+).
 *
 * Preconditions: a promise settles once, and a later attempt to settle it
 * changes nothing. A handler runs once, after the promise settles and never
 * before then() returns; a handler that throws rejects the promise then()
 * returned. A missing handler passes the value or the error on.
 *
 * Thread-safety: one event loop owns a promise and runs its handlers; the
 * implementation says how.
 *
 * Side effects: then() registers the handlers and returns at once; they run
 * when the promise settles, on the implementation's event loop.
 *
 * Example:
 *
 *     $promises->resolved($state)
 *         ->then(static fn (PayloadState $state): Promise => $enrich($state))
 *         ->then(null, static fn (\Throwable $error): PayloadState => $state->withError($error));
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
 * @template TValue
 *
 * @api
 * @see https://promisesaplus.com/
 */
interface Promise
{
    /**
     * Chains a promise settled by the handler that runs: with its return
     * value, adopted when it is a promise, or with the Throwable it throws.
     *
     * @template TNext
     *
     * @param (callable(TValue): (TNext|Promise<TNext>))|null     $onFulfilled
     * @param (callable(\Throwable): (TNext|Promise<TNext>))|null $onRejected
     *
     * @return Promise<TNext>
     */
    public function then(?callable $onFulfilled = null, ?callable $onRejected = null): Promise;
}
