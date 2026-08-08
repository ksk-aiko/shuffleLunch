<?php

class LunchGrouper
{
    /**
     * @param list<array{id: int, name: string, created_at: string}> $employees
     * @return list<list<array{id: int, name: string, created_at: string}>>
     */
    public function group(array $employees): array
    {
        shuffle($employees);

        if (count($employees) % 2 === 0) {
            return array_chunk($employees, 2);
        }

        $groups = [array_slice($employees, 0, 3)];
        $remainingEmployees = array_slice($employees, 3);

        return array_merge($groups, array_chunk($remainingEmployees, 2));
    }
}
