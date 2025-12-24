<?php

namespace robchett\AoC2025\day1;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day4.php');

function run(string $input, bool $recurse = false): int
{
    $map = explode("\n", $input) |> (fn($lines) => array_map(str_split(...), $lines));
    $width = count($map[0]);
    $height = count($map);


    $availableRolls = 0;
    do {
        $additionalFound = false;
        $newMap = $map;
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                if ($map[$y][$x] === '.') {
                    continue;
                }
                $adjacent = 0;
                foreach ([-1, 0, 1] as $dx) {
                    foreach ([-1, 0, 1] as $dy) {
                        if (($map[$y + $dy][$x + $dx] ?? '') === '@') {
                            $adjacent++;
                        }
                    }
                }
                if ($adjacent <= 4) {
                    $availableRolls++;
                    $additionalFound = true;
                    $newMap[$y][$x] = '.';
                }
            }
        }
        $map = $newMap;
    } while ($recurse && $additionalFound);
    return $availableRolls;
}

test(fn($value) => run($value), $testInput, 13);
answer(fn($value) => run($value), $realInput);

test(fn($value) => run($value, true), $testInput, 43);
answer(fn($value) => run($value, true), $realInput);