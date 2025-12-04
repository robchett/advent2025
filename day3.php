<?php

namespace robchett\AoC2025\day1;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day3.php');

function run(string $input, int $digitsNeeded): int
{
    return $input
            |> (fn($line) => explode("\n", $line))
            |> (fn($banks) => array_map(
                fn($bank) => str_split($bank) |> (fn($batteries) => locateHighestJolts($batteries, $digitsNeeded))
                , $banks))
            |> array_sum(...);
}

function locateHighestJolts(array $batteries, int $digitsNeeded): int
{
    if ($digitsNeeded == 0) {
        return 0;
    }

    $maxDigit = 9;
    while ($maxDigit) {
        $index = array_search($maxDigit, $batteries);
        if ($index !== false && $index + $digitsNeeded <= count($batteries)) {
            return ($maxDigit * (10 ** ($digitsNeeded - 1))) + locateHighestJolts(array_slice($batteries, $index + 1), $digitsNeeded - 1);
        }
        $maxDigit--;
    }
    return 0;
}

test(fn($value) => run($value, 2), $testInput, 357);
answer(fn($value) => run($value, 2), $realInput);

test(fn($value) => run($value, 12), $testInput, 3121910778619);
answer(fn($value) => run($value, 12), $realInput);