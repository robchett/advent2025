<?php

namespace robchett\AoC2025\day1;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day11.php');

function run(string $input, string $start, string $end): int
{
    $rawMachines = $input
            |> new \Exploder("\n")
            |> new \Mapper(new \Exploder(' '))
            |> new \Mapper(function (array $line) {
                return [array_shift($line), $line];
            });

    $machines = [];
    foreach ($rawMachines as [$name, $outputs]) {
        $name = trim($name, ':');
        $machines[$name] = $outputs;
    }

    $cache = [$start => 1];
    $traverse = function ($end) use ($machines, &$cache, &$traverse) {
        $total = 0;
        foreach ($machines as $key => $path) {
            if (in_array($end, $path)) {
                $total += ($cache[$key] ??= $traverse($key));
            }
        }
        return $total;
    };


    return $traverse($end);
}

function run2(string $input): int
{
    foreach ([['fft', 'dac'], ['dac', 'fft']] as [$start, $end]) {
        if ($routesBetweenDevices = run($input, $start, $end)) {
            $routesToStart = run($input, 'svr', $start);
            $routesToEnd = run($input, $end, 'out');
            return $routesBetweenDevices * $routesToStart * $routesToEnd;
        }
    }
    return 0;
}

test(fn($value) => run($value, 'you', 'out'), $testInput, 5);
answer(fn($value) => run($value, 'you', 'out'), $realInput);

//test(fn($value) => run2($value), <<<TXT
//svr: aaa bbb
//aaa: fft
//fft: ccc
//bbb: tty
//tty: ccc
//ccc: ddd eee
//ddd: hub
//hub: fff
//eee: dac
//dac: fff
//fff: ggg hhh
//ggg: out
//hhh: out
//TXT
//, 2);
answer(fn($value) => run2($value), $realInput);