<?php

namespace robchett\AoC2025\day1;

use BcMath\Number;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day5.php');

function run(string $input): int
{
    $list = explode("\n", $input);
    $gap = array_search('', $list);
    $ranges = array_slice($list, 0, $gap);
    $ingredients = array_slice($list, $gap + 1);

    $ranges = array_map(fn($line) => explode('-', $line) |> (fn ($range) => [new Number($range[0]), new Number($range[1])]), $ranges);

    return array_map(fn($ingredient) => isFresh($ingredient, $ranges), $ingredients) |> filter(...) |> count(...);
}

/** @param array{int, int}[] $ranges */
function isFresh(string $ingredient, array $ranges): bool
{
    $ingredient = new Number($ingredient);
    foreach ($ranges as [$start, $end]) {
        if ($ingredient->compare($start) >= 0 && $ingredient->compare($end) <= 0) {
            return true;
        }
    }
    return false;
}

function run2(string $input): string
{
    $list = explode("\n", $input);
    $gap = array_search('', $list);
    $ranges = array_slice($list, 0, $gap);
    $ranges = array_map(fn($line) => explode('-', $line) |> (fn ($range) => [new Number($range[0]), new Number($range[1])]), $ranges);

    $passes = 1;
    do {
        $adjustmentMade = false;
        $parsedRanges = [];
        while ([$start, $end] = array_shift($ranges)) {
            foreach ($parsedRanges as $i => [$checkStart, $checkEnd]) {
                // If either start or end is in a range then expand that range.
                if ($start->compare($checkStart) >= 0 && $start->compare($checkEnd) <= 0) {
                    if ($end->compare($checkEnd) >= 0) {
                        $parsedRanges[$i][1] = $end;
                        $adjustmentMade = true;
                    }
                    // Fully contained, do nothing
                    continue 2;
                }
                if ($end->compare($checkStart) >= 0 && $end->compare($checkEnd) <= 0) {
                    if ($start->compare($checkStart) <= 0) {
                        $parsedRanges[$i][0] = $start;
                        $adjustmentMade = true;
                    }
                    // Fully contained, do nothing
                    continue 2;
                }
                // Remove ranges that are fully absorbed by this one
                if ($end->compare($checkEnd) >= 0 && $start->compare($checkStart) <= 0) {
                   $parsedRanges[$i] = null;
                }
            }
            $parsedRanges = array_filter($parsedRanges);
            $parsedRanges[] = [$start, $end];
        }
        $ranges = $parsedRanges;
        print_r("Pass: " . count($ranges) . "\n");
        $passes++;
    } while ($adjustmentMade);
    $total = new Number(0);
    foreach ($ranges as [$start, $end]) {
        $total = $total->add($end->sub($start)->add(1));
    }
    return $total->value;
}

test(fn($value) => run($value), $testInput, 3);
answer(fn($value) => run($value), $realInput);

test(fn($value) => run2($value), $testInput, "14");
answer(fn($value) => run2($value), $realInput);