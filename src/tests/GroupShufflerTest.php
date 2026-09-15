<?php

use PHPUnit\Framework\TestCase;

class GroupShufflerTest extends TestCase
{
    public function testEvenNumberOfEmployeesAreSplitIntoPairs(): void
    {
        $employees = [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
            ['id' => 3, 'name' => 'Carol'],
            ['id' => 4, 'name' => 'Dave'],
        ];

        $groups = GroupShuffler::shuffleIntoGroups($employees);

        $this->assertCount(2, $groups);
        foreach ($groups as $group) {
            $this->assertCount(2, $group);
        }
    }

    public function testOddNumberOfEmployeesPutsThreeInTheFirstGroup(): void
    {
        $employees = [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
            ['id' => 3, 'name' => 'Carol'],
            ['id' => 4, 'name' => 'Dave'],
            ['id' => 5, 'name' => 'Eve'],
        ];

        $groups = GroupShuffler::shuffleIntoGroups($employees);

        $this->assertCount(2, $groups);
        $this->assertCount(3, $groups[0]);
        $this->assertCount(2, $groups[1]);
    }

    public function testSingleEmployeeResultsInOneGroup(): void
    {
        $employees = [
            ['id' => 1, 'name' => 'Alice'],
        ];

        $groups = GroupShuffler::shuffleIntoGroups($employees);

        $this->assertCount(1, $groups);
        $this->assertCount(1, $groups[0]);
    }

    public function testAllEmployeesAreKeptAfterShuffling(): void
    {
        $employees = [
            ['id' => 1, 'name' => 'Alice'],
            ['id' => 2, 'name' => 'Bob'],
            ['id' => 3, 'name' => 'Carol'],
            ['id' => 4, 'name' => 'Dave'],
            ['id' => 5, 'name' => 'Eve'],
            ['id' => 6, 'name' => 'Frank'],
            ['id' => 7, 'name' => 'Grace'],
        ];

        $groups = GroupShuffler::shuffleIntoGroups($employees);

        $flattened = array_merge(...$groups);
        $flattenedIds = array_column($flattened, 'id');
        $originalIds = array_column($employees, 'id');

        sort($flattenedIds);
        sort($originalIds);

        $this->assertSame($originalIds, $flattenedIds);
    }

    public function testEmptyEmployeeListReturnsNoGroups(): void
    {
        $groups = GroupShuffler::shuffleIntoGroups([]);

        $this->assertSame([], $groups);
    }
}
