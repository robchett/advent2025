<?php

namespace robchett\AoC2025\day1;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day1.php');

function run(string $input): int
{
    return $input
            |> (fn($lines) => explode("\n", $lines)) // Split the lines
            |> (fn($lines) => array_map(fn($line) => [$line[0], substr($line, 1)], $lines)) // Form [$dir, $count] pairs
            |> (fn($pairs) => array_reduce($pairs, function($acc, $pair) { $acc[] = (100 + array_last($acc) + (($pair[0] == 'L' ? -1 : 1) * $pair[1]))  % 100; return $acc; }, [50])) // Work out the position ion the ring
            |> (fn($positions) => array_filter($positions, fn($pos) => $pos === 0)) // Find the 0s
            |> count(...) // Return the count
    ;
}

test(run(...), $testInput, 3);
answer(run(...), $realInput);

function run2(string $input): int
{
    return $input
            |> (fn($lines) => explode("\n", $lines)) // Split the lines
            |> (fn($lines) => array_map(fn($line) => [$line[0], substr($line, 1)], $lines)) // Form [$dir, $count] pairs
            |> (fn($pairs) => array_reduce($pairs, function($acc, $pair) { $acc[] = array_last($acc) + (($pair[0] == 'L' ? -1 : 1) * $pair[1]); return $acc; }, [5000050])) // Work out the position ion the ring
            |> array_pair_with_next(...)
            |> (fn($pairs) => array_map(fn($pair) =>
                abs(hundreds($pair[0]) - hundreds($pair[1])) // Work out how many 100s we moved
                + match(true) {
                    $pair[1] % 100 === 0 && $pair[1] < $pair[0] => 1, // We ended on a 00 by moving down, add 1
                    $pair[0] % 100 === 0 && $pair[1] < $pair[0] => -1, // We started on a 00 and moved down, remove 1
                    default => 0,
                }
            , $pairs))
            |> array_sum(...) // Return the count
        ;
}

function hundreds($v): int
{
    return floor($v / 100);
}

function array_pair_with_next($array): array
{
    $res = [];
    $prev = null;
    foreach ($array as $value) {
        if (!is_null($prev)) {
            $res[] = [$prev, $value];
        }
        $prev = $value;
    }
    return $res;
}

test(run2(...), $testInput, 6);
answer(run2(...), $realInput);