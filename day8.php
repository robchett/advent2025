<?php

namespace robchett\AoC2025\day1;

use BcMath\Number;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day8.php');

function run(string $input, int $limit): array
{
    $junctions = $input
            |> new \Exploder("\n")
            |> new \Mapper(new \Exploder(','));
    $pairs = [];
    for ($i = 0; $i < count($junctions); $i++) {
        for ($j = $i + 1; $j < count($junctions); $j++) {
            $dist = euclid_3d(...$junctions[$i], ...$junctions[$j]);
            $pairs[$dist] = [$i, $j];
        }
    }

    ksort($pairs);

    $circuits = [];
    $part1 = 0;
    $iterations = 0;
    do {
        if ($iterations == $limit) {
            $sizes = $circuits |> new \Mapper(count(...));
            sort($sizes, SORT_DESC);
            $part1 = array_product(array_slice(array_reverse($sizes), 0, 3));
        }
        $iterations++;
        $pair = array_shift($pairs);
        $lIndex = -1;
        for ($j = 0; $j < count($circuits); $j++) {
            if (in_array($pair[0], $circuits[$j])) {
                $lIndex = $j;
                break;
            }
        }
        $rIndex = -1;
        for ($j = 0; $j < count($circuits); $j++) {
            if (in_array($pair[1], $circuits[$j])) {
                $rIndex = $j;
                break;
            }
        }

        if ($rIndex < 0 && $lIndex < 0) {
            $circuits[] = [$pair[0], $pair[1]];
        } else if ($rIndex == $lIndex) {
            //$limit++;
        } else if ($rIndex >= 0 && $lIndex >= 0) {
            $circuits[$lIndex] = [...$circuits[$lIndex], ...$circuits[$rIndex]];
            unset($circuits[$rIndex]);
            $circuits = array_values($circuits);
        } else if ($rIndex >= 0) {
            $circuits[$rIndex][] = $pair[0];
        } else if ($lIndex >= 0) {
            $circuits[$lIndex][] = $pair[1];
        }
    } while (!(count($circuits) == 1 && count($circuits[0]) == count($junctions)));

    return [$part1, $junctions[$pair[0]][0] * $junctions[$pair[1]][0]];
}

function euclid_3d($x1, $y1, $z1, $x2, $y2, $z2): float
{
    return (($x1 - $x2) ** 2) + (($y1 - $y2) ** 2) + (($z1 - $z2) ** 2);
}

test(fn($value) => run($value, 10), $testInput, [40, 25272]);
answer(fn($value) => run($value, 1000), $realInput);