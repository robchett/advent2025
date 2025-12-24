<?php

namespace robchett\AoC2025\day1;

use BcMath\Number;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day6.php');

function run(string $input): int
{
    $list = explode("\n", $input);
    $colomised = $list |> new \Mapper(new \Exploder(' ')) |> new \Mapper(new \Filter()) |> new \Mapper(array_values(...));
    $rows = count($list);

    $puzzles = [];
    for ($i = 0; $i < $rows; $i++) {
        for ($j = 0; $j < count($colomised[0]); $j++) {
            $puzzles[$j][] = $colomised[$i][$j];
        }
    }

    $results = $puzzles |> new \Mapper(function ($puzzle) {
            $op = array_pop($puzzle);
            return match ($op) {
                '*' => array_product($puzzle),
                '+' => array_sum($puzzle),
            };
        });
    return $results |> array_sum(...);
}

function run2(string $input): int
{
    $characterMap = explode("\n", $input) |> new \Mapper(str_split(...));
    $max = $characterMap |> new \Mapper(count(...)) |> max(...);
    $lastRow = array_pop($characterMap);

    $puzzles = [];
    $puzzle = [];
    for ($i = $max - 1; $i >= 0; $i--) {
        $number = '';
        for ($r = 0; $r < count($characterMap); $r++) {
            $number .= $characterMap[$r][$i] ?? '';
        }
        $puzzle[] = (int) $number;
        if (($lastRow[$i] ?? ' ') !== ' ') {
            $puzzle[] = $lastRow[$i];
            $puzzles[] = $puzzle;
            $puzzle = [];
            $i--;
        }
    }

    $results = $puzzles |> new \Mapper(function ($puzzle) {
            $op = array_pop($puzzle);
            return match ($op) {
                '*' => array_product($puzzle),
                '+' => array_sum($puzzle),
            };
        });
    return $results |> array_sum(...);
}

test(fn($value) => run($value), $testInput, 4277556);
answer(fn($value) => run($value), $realInput);

test(fn($value) => run2($value), $testInput, 3263827);
answer(fn($value) => run2($value), $realInput);