<?php

namespace robchett\AoC2025\day1;

use BcMath\Number;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day10.php');

function run(string $input): int
{
    $puzzles = $input
            |> new \Exploder("\n")
            |> new \Mapper(new \Exploder(' '))
            |> new \Mapper(function (array $line) {
                $target = array_shift($line);
                $power = array_pop($line);
                return [
                    'target' => $target
                            |> new \Replacer(["[", "]", ".", "#"], ["", "", "0", "1"])
                            |> strrev(...)
                            |> (fn($str) => intval($str, 2)),
                    'commands' => $line
                            |> new \Mapper(function ($command) {
                                return $command
                                        |> new \Replacer(["(", ")",], "")
                                        |> new \Exploder(',')
                                        |> new \Mapper(fn($v) => 2 ** $v)
                                        |> array_sum(...);
                            }),
                    'power' => $power
                            |> new \Replacer(["{", "}",], "")
                            |> new \Exploder(',')
                ];
            });

    $results = [];
    foreach ($puzzles as ['target' => $target, 'commands' => $commands]) {
        $presses = 1;
        $permutations = [0 => true];
        while($presses <= count($commands)) {
            $newPermutations = [];
            foreach ($permutations as $state => $_) {
                foreach ($commands as $command) {
                    $value = $state ^ $command;
                    if ($value == $target) {
                        $results[] = $presses;
                        continue 4;
                    }
                    $newPermutations[$value] = true;
                }
            }
            $permutations = $newPermutations;
            $presses++;
        }

        print_r([$target, $commands, $permutations]);
    }

    return array_sum($results);
}

function run2_brute_force(string $input): int
{
    $puzzles = $input
            |> new \Exploder("\n")
            |> new \Mapper(new \Exploder(' '))
            |> new \Mapper(function (array $line) {
                $target = array_shift($line);
                $power = array_pop($line);
                return [
                    'target' => $target
                            |> new \Replacer(["[", "]", ".", "#"], ["", "", "0", "1"])
                            |> strrev(...)
                            |> (fn($str) => intval($str, 2)),
                    'commands' => $line
                            |> new \Mapper(function ($command) {
                                return $command
                                        |> new \Replacer(["(", ")",], "")
                                        |> new \Exploder(',')
                                        |> new \Mapper(intval(...));
                            }),
                    'power' => $power
                            |> new \Replacer(["{", "}",], "")
                            |> new \Exploder(',')
                            |> new \Mapper(intval(...))
                ];
            });

    $results = [];
    foreach ($puzzles as ['power' => $target, 'commands' => $commands]) {
        $targetKey = implode(',', $target);
        $permutations = [implode(',', array_fill(0, count($target), 0)) => [array_fill(0, count($target), 0), 0]];
        $targetPermutations = [];
        foreach ($target as $i => $digit) {
            $newPermutations = [];
            $applicableCommands = array_filter($commands, fn($command) => in_array($i, $command) && min($command) == $i);
            do {
                foreach ($permutations as $key => [$orig, $presses]) {
                    if ($orig[$i] == $digit) {
                        $targetPermutations[$key] ??= [$orig, $presses];
                        continue;
                    }
                    foreach ($applicableCommands as $command) {
                        $value = $orig;
                        foreach ($command as $v) {
                            $value[$v]++;
                            if ($value[$v] > $target[$v]) {
                                continue 2;
                            }
                        }
                        $key = implode(',', $value);
                        if ($value[$i] == $digit) {
                            $targetPermutations[$key] ??= [$value, min($targetPermutations[$key][1] ?? INF, $presses + 1)];
                            continue;
                        }
                        $newPermutations[$key] = [$value, $presses + 1];
                    }
                }
                $permutations = $newPermutations;
                $newPermutations = [];
                // print_r(['A', $applicableCommands, array_keys($permutations)]);
            } while ($permutations);
            $permutations = $targetPermutations;
            $targetPermutations = [];
            // print_r(['B', $target, $applicableCommands, $permutations]);
        }
        print_r($permutations);
        $results[] = $permutations[$targetKey][1] or exit ('No answer found for ' . $targetKey);
    }

    print_r($results);
    return array_sum($results);
}


function run2(string $input): int
{
    $puzzles = $input
            |> new \Exploder("\n")
            |> new \Mapper(new \Exploder(' '))
            |> new \Mapper(function (array $line) {
                $target = array_shift($line);
                $power = array_pop($line);
                return [
                    'target' => $target
                            |> new \Replacer(["[", "]", ".", "#"], ["", "", "0", "1"])
                            |> strrev(...)
                            |> (fn($str) => intval($str, 2)),
                    'commands' => $line
                            |> new \Mapper(function ($command) {
                                return $command
                                        |> new \Replacer(["(", ")",], "")
                                        |> new \Exploder(',')
                                        |> new \Mapper(intval(...));
                            }),
                    'power' => $power
                            |> new \Replacer(["{", "}",], "")
                            |> new \Exploder(',')
                            |> new \Mapper(intval(...))
                ];
            });


    $results = [];
    foreach ($puzzles as ['power' => $target, 'commands' => $commands]) {
        $matrix = array_fill(0, count($commands), array_fill(0, count($target), 0));
        foreach ($commands as $i => $command) {
            foreach ($command as $j) {
                $matrix[$i][$j] = 1;
            }
        }

        $determinant = \GaussianElimination($matrix, $target);

        print_r([$matrix, $target, $determinant]);

        exit;
    }

    print_r($results);
    return array_sum($results);
}

ini_set('memory_limit', -1);

test(fn($value) => run($value), $testInput, 7);
answer(fn($value) => run($value), $realInput);

test(fn($value) => run2($value), $testInput, 33);
answer(fn($value) => run2($value), $realInput);