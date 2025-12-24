<?php

namespace robchett\AoC2025\day1;

use BcMath\Number;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day7.php');

function run(string $input): array
{
    $map = $input |> new \Exploder("\n") |> new \Mapper(str_split(...));
    $cols = count($map[0]);

    $splits = 0;
    $tachyonRow = array_fill(0, $cols, 0);
    foreach ($map as $row) {
        $newTachyonRow = array_fill(0, $cols, 0);
        foreach ($row as $i => $val) {
            if ($val == 'S') {
                $newTachyonRow[$i] = 1;
                continue;
            }
            if ($tachyonRow[$i] != 0) {
                if ($val == '.') {
                    $newTachyonRow[$i] += $tachyonRow[$i];
                }
                if ($val == '^') {
                    $splits++;
                    $newTachyonRow[$i - 1] += $tachyonRow[$i];
                    $newTachyonRow[$i + 1] += $tachyonRow[$i];
                }
            }
        }
        $tachyonRow = $newTachyonRow;
    }

    return [$splits, array_sum($tachyonRow)];
}

test(fn($value) => run($value), $testInput, [21, 40]);
answer(fn($value) => run($value), $realInput);