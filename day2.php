<?php

namespace robchett\AoC2025\day1;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day2.php');

function run(string $input, string $splitType): int
{
    return $input
            |> (fn($line) => explode(",", $line))
            |> (fn($ranges) => array_map(fn($range) => explode('-', $range)
                    |> (fn($range) => findCodes($range, $splitType))
                    |> array_sum(...)
                , $ranges))
            |> array_sum(...);
}

function findCodes(array $range, string $splitType): array
{
    $splits = [
        'half' => [
            [],
            [],
            [1],
            [],
            [2],
            [],
            [3],
            [],
            [4],
            [],
            [5],
        ],
        'even' => [
            [],
            [],
            [1],
            [1],
            [1, 2],
            [1],
            [1, 2, 3],
            [1],
            [1, 2, 4],
            [1, 3],
            [1, 2, 5],
        ]
    ];
    $res = [];
    [$min, $max] = [$range[0], $range[1]];
    foreach (range($min, $max) as $i) {
        $length = log10($i) |> ceil(...) |> toint(...);
        $lengths = $splits[$splitType][$length];
        foreach ($lengths as $length) {
            if (str_split($i, $length) |> array_unique(...) |> count(...) === 1) {
                $res[] = $i;
                continue 2;
            }
        }
    }
    return $res;
}

test(fn($value) => run($value, 'half'), $testInput, 1227775554);
answer(fn($value) => run($value, 'half'), $realInput);

test(fn($value) => run($value, 'even'), $testInput, 4174379265);
answer(fn($value) => run($value, 'even'), $realInput);
;