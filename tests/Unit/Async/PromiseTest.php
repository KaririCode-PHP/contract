<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Async;

use ArrayObject;
use KaririCode\Contract\Async\Promise;
use KaririCode\Contract\Async\PromiseFactory;
use KaririCode\Contract\Tests\Unit\Async\Fixture\QueuedPromise;
use KaririCode\Contract\Tests\Unit\Async\Fixture\QueuedPromiseFactory;
use KaririCode\Contract\Tests\Unit\Async\Fixture\TaskQueue;
use LogicException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Throwable;

/**
 * The semantics the port documents, on a reference implementation: what
 * the pipeline of ARFA 1.3's Algorithm 2 relies on (ADR-013).
 */
final class PromiseTest extends TestCase
{
    private TaskQueue $tasks;

    private PromiseFactory $promises;

    #[\Override]
    protected function setUp(): void
    {
        $this->tasks = new TaskQueue();
        $this->promises = new QueuedPromiseFactory($this->tasks);
    }

    #[Test]
    public function aHandlerRunsAfterThenReturnsNeverBefore(): void
    {
        $ran = new ArrayObject();
        $this->promises->resolved(21)->then(static function (int $value) use ($ran): void {
            $ran[] = $value;
        });

        self::assertSame([], $ran->getArrayCopy(), 'not inside then()');

        $this->tasks->run();

        self::assertSame([21], $ran->getArrayCopy());
    }

    #[Test]
    public function aPromiseReturnedByAHandlerIsAdopted(): void
    {
        $promises = $this->promises;

        $doubled = self::settled($this->tasks, $promises->resolved(21)->then(static fn(int $value): Promise => $promises->resolved($value * 2)));

        self::assertSame(42, $doubled);
    }

    #[Test]
    public function anErrorPropagatesUntilARejectionHandlerRecoversIt(): void
    {
        $skipped = new ArrayObject();
        $chain = $this->promises->resolved('state')
            ->then(static fn(string $state): never => throw new LogicException("{$state}: stage 1 failed"))
            ->then(static function (mixed $state) use ($skipped): mixed {
                $skipped[] = $state;

                return $state;
            })
            ->then(null, static fn(Throwable $error): string => 'recovered from ' . $error->getMessage());

        self::assertSame('recovered from state: stage 1 failed', self::settled($this->tasks, $chain));
        self::assertSame([], $skipped->getArrayCopy(), 'the fulfilment handler after the failure did not run');
    }

    #[Test]
    public function aPromiseSettlesOnce(): void
    {
        $promise = new QueuedPromise($this->tasks);
        $promise->resolve('first');
        $promise->resolve('second');
        $promise->reject(new LogicException('late'));

        self::assertSame('first', self::settled($this->tasks, $promise));
    }

    #[Test]
    public function theFactoryStartsAChainFromAValueOrAPromise(): void
    {
        $adopted = $this->promises->resolved($this->promises->resolved('inner'));
        $rejected = $this->promises->rejected(new LogicException('refused'));

        self::assertSame('inner', self::settled($this->tasks, $adopted));
        self::assertSame('refused', self::settled($this->tasks, $rejected->then(null, static fn(Throwable $error): string => $error->getMessage())));
    }

    #[Test]
    public function algorithmTwoComposesAPipelineOfPromises(): void
    {
        $promises = $this->promises;
        $stages = [
            static fn(array $state): array => [...$state, 'normalized'],
            static fn(array $state): Promise => $promises->resolved([...$state, 'enriched']),
            static fn(array $state): never => throw new LogicException('persist failed'),
        ];
        $chain = $promises->resolved(['raw']);

        foreach ($stages as $stage) {
            $chain = $chain->then($stage);
        }

        $accumulated = $chain->then(null, static fn(Throwable $error): array => ['error' => $error->getMessage()]);

        self::assertSame(['error' => 'persist failed'], self::settled($this->tasks, $accumulated));
    }

    /** Runs the queue and returns what the promise settled with. */
    private static function settled(TaskQueue $tasks, Promise $promise): mixed
    {
        $outcome = new ArrayObject();
        $promise->then(static function (mixed $value) use ($outcome): void {
            $outcome['value'] = $value;
        });
        $tasks->run();

        return $outcome['value'] ?? null;
    }
}
