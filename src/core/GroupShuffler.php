<?php

class GroupShuffler
{
    /**
     * 社員の配列をランダムにシャッフルし、ランチ用のグループに分割する。
     *
     * 偶数人数の場合は2人ずつのグループに、奇数人数の場合は
     * 最初のグループを3人にして残りを2人ずつのグループに分割する。
     *
     * @param array $employees
     * @return array<int, array>
     */
    public static function shuffleIntoGroups(array $employees): array
    {
        shuffle($employees);

        $totalEmployees = count($employees);

        if ($totalEmployees % 2 === 0) {
            // 偶数の場合は2人ずつのグループに分ける
            return array_chunk($employees, 2);
        }

        // 奇数の場合は、最初の3人を1つのグループにし、残りを2人ずつに分ける
        $firstGroup = array_slice($employees, 0, 3);
        $remainingEmployees = array_slice($employees, 3);

        $groups = [$firstGroup];
        if (!empty($remainingEmployees)) {
            $groups = array_merge($groups, array_chunk($remainingEmployees, 2));
        }

        return $groups;
    }
}
