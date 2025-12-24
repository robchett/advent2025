<?php

namespace robchett\AoC2025\day1;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day12.php');

function run(string $input): int
{
    $lines = $input
            |> new \Exploder("\n");

    $presents = $lines
            |> (fn ($lines) => array_slice($lines, 0, 30))
            |> (fn ($lines) => array_chunk($lines, 5))
            |> new \Mapper(fn ($lines) => implode('', $lines))
            |> new \Mapper(fn ($line) => $line |> str_split(...) |> (fn($a) => array_filter($a, fn($c) => $c === '#')) |> count(...));
    $puzzles = $lines
            |> (fn ($lines) => array_slice($lines, 30))
            |> new \Mapper(new \Exploder(' '))
            |> new \Mapper(function (array $line) {
                $grid = explode('x', trim(array_shift($line), ':'));
                return [$grid, $line];
            });

    print_r($presents);
    $acceptble = 0;
    foreach ($puzzles as [$grid, $counts]) {
        if (7 * array_sum($counts) < array_product($grid)) {
            $acceptble++;
        }
    }
    return $acceptble;
}

// test(fn($value) => run($value, ), $testInput, 5);
answer(fn($value) => run($value), $realInput);
