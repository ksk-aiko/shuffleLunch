<?php

use PHPUnit\Framework\TestCase;

class LunchGrouperTest extends TestCase
{
    public function testItCreatesPairsForAnEvenNumberOfEmployees(): void
    {
        $groups = (new LunchGrouper())->group($this->employees(4));

        self::assertCount(2, $groups);
        self::assertSame([2, 2], array_map('count', $groups));
        self::assertSame([1, 2, 3, 4], $this->employeeIds($groups));
    }

    public function testItCreatesOneGroupOfThreeForAnOddNumberOfEmployees(): void
    {
        $groups = (new LunchGrouper())->group($this->employees(5));

        self::assertSame([3, 2], array_map('count', $groups));
        self::assertSame([1, 2, 3, 4, 5], $this->employeeIds($groups));
    }

    /**
     * @return list<array{id: int, name: string, created_at: string}>
     */
    private function employees(int $count): array
    {
        return array_map(
            static fn (int $id): array => [
                'id' => $id,
                'name' => 'Employee ' . $id,
                'created_at' => '2026-01-01 00:00:00',
            ],
            range(1, $count)
        );
    }

    /**
     * @param list<list<array{id: int, name: string, created_at: string}>> $groups
     * @return list<int>
     */
    private function employeeIds(array $groups): array
    {
        $ids = array_column(array_merge(...$groups), 'id');
        sort($ids);

        return $ids;
    }
}
