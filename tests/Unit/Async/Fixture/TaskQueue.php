<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Async\Fixture;

use Closure;

/**
 * The smallest event loop a promise needs: tasks run in order, later.
 *
 * Example: `$tasks->defer($task); $tasks->run();`
 */
final class TaskQueue
{
    /** @var list<Closure(): void> */
    private array $tasks = [];

    public function defer(Closure $task): void
    {
        $this->tasks[] = $task;
    }

    public function run(): void
    {
        for ($next = 0; $next < count($this->tasks); ++$next) {
            ($this->tasks[$next])();
        }

        $this->tasks = [];
    }
}
