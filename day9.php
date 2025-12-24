<?php

namespace robchett\AoC2025\day1;

use BcMath\Number;

require('pipeFunctions.php');
[$testInput, $realInput] = require('inputs/day9.php');

function run(string $input): int
{
    $tiles = $input
            |> new \Exploder("\n")
            |> new \Mapper(new \Exploder(','));
    $pairs = [];
    for ($i = 0; $i < count($tiles); $i++) {
        for ($j = $i + 1; $j < count($tiles); $j++) {
            $dist = area(...$tiles[$i], ...$tiles[$j]);
            $pairs[$dist] = [$tiles[$i], $tiles[$j]];
        }
    }

    ksort($pairs);

    return array_key_last($pairs);
}

function area($x1, $y1, $x2, $y2): int
{
    return (int)((abs($x1 - $x2) + 1) * (abs($y1 - $y2) + 1));
}

function run2(string $input): int
{
    $tiles = $input
            |> new \Exploder("\n")
            |> new \Mapper(new \Exploder(','));
    $tiles[] = $tiles[0];

    $areaX = 0;
    $areaY = 0;
    $pairs = [];
    for ($i = 0; $i < count($tiles); $i++) {
        $areaX = max($areaX, $tiles[$i][0]);
        $areaY = max($areaY, $tiles[$i][1]);
        for ($j = $i + 1; $j < count($tiles); $j++) {
            $dist = area(...$tiles[$i], ...$tiles[$j]);
            $pairs[$dist] = [$i, $j];
        }
    }
    $areaX+=2;
    $areaY+=2;

    ksort($pairs);
    $pairs = array_reverse($pairs, true);

    $verticalLines = [];
    $horizontalLines = [];

    $svg = '';

    for ($i = 1; $i < count($tiles); $i++) {
        [$x1, $y1] = $tiles[$i - 1];
        [$x2, $y2] = $tiles[$i];
        if ($x1 == $x2) {
            $verticalLines[] = [$x2, min($y2, $y1), max($y2, $y1)];
        } else {
            $horizontalLines[] = [$y2, min($x2, $x1), max($x2, $x1)];
        }

        $x1++; $x2++; $y1++; $y2++;
        $svg .= "<line x1='$x1' y1='$y1' x2='$x2' y2='$y2' stroke='black' stroke-linecap='square' stroke-width='50' />\n";
    }

    foreach ($verticalLines as [$x, $y1, $y2]) {
        foreach ($horizontalLines as [$y, $x1, $x2]) {
            if ($y1 < $y && $y < $y2 && $x1 < $x && $x < $x2) {
                exit ("Lines overlap($x -> $y1, $y2) ($y -> $x1, $x2)");
            }
        }
    }

    foreach ($pairs as $area => [$i, $j]) {
        $overlaps = '';

        [$x1, $y1] = $tiles[$i];
        [$x2, $y2] = $tiles[$j];

        // Check if the other two corners are inside the shape using ray-casting
        foreach ([[$x1, $y2], [$x2, $y1]] as [$cx, $cy]) {
            $intercepts = 0;
            foreach ($horizontalLines as [$iy, $ix1, $ix2]) {
                if ($ix1 <= $cx && $ix2 >= $cx && $cy == $iy) {
                    print_r("  + [$cx, $cy] falls on Y:$iy, X:$ix1->$ix2\n");
                    continue 2;
                }
            }
            foreach ($verticalLines as [$ix, $iy1, $iy2]) {
                if ($iy1 <= $cy && $iy2 >= $cy && $cx == $ix) {
                    print_r("  + [$cx, $cy] falls on X:$ix, Y:$iy1->$iy2\n");
                    continue 2;
                }
            }

            foreach ($verticalLines as [$ix, $iy1, $iy2]) {
                if ($iy1 <= $cy && $iy2 > $cy && $cx < $ix) {
                    $overlaps .= "<line x1='$ix' y1='$iy1' x2='$ix' y2='$iy2' stroke='purple' stroke-linecap='square' stroke-width='50' />\n";
                    print_r("  ? [$cx, $cy] intersects X:$ix, Y:$iy1->$iy2\n");
                    $intercepts++;
                }
            }
            if ($intercepts % 2 == 0) {
                if ($intercepts > 1) {
                    print_r("  - Skipping as [$cx, $cy] not in [{$x1}, {$y1}], [{$x2}, {$y2}] ($intercepts)\n");
                }
                continue 2;
            }
        }

        $minX = min($x1, $x2);
        $maxX = max($x1, $x2);
        $minY = min($y1, $y2);
        $maxY = max($y1, $y2);

        $directions = [
            [
                $horizontalLines,
                [[$minX, $minY, $maxY], [$maxX, $minY, $maxY]],
            ],
            [
                [[$minY, $minX, $maxX], [$maxY, $minX, $maxX]],
                $verticalLines,
            ],
        ];

        foreach ($directions as [$vertical, $horizontal]) {
            foreach ($vertical as [$ex, $ey1, $ey2]) {
                foreach ($horizontal as [$iy, $ix1, $ix2]) {
                    if ($ix1 < $ex && $ix2 > $ex && $ey1 < $iy && $ey2 > $iy) {
                        print_r("  - [$ex, $ey1, $ey2] intersects on [$iy, $ix1, $ix2]\n");
                        continue 4;
                    }
                }
            }
        }

        //               (ex, ey1)
        //               |
        //   (ix1, iy) ----- (ix2, iy)
        //               |
        //               (ex, ey2)


        print_r("  Found $area ($i, $j) [{$x1}, {$y1}], [{$x2}, {$y2}]\n");

        file_put_contents('/var/www/advent/2025/day9.svg', <<<SVG
        <svg viewBox="0 0 $areaX $areaY" xmlns="http://www.w3.org/2000/svg">
            $svg
            <line x1='$x1' y1='0' x2='$x1' y2='$areaY' stroke='red' stroke-linecap='square' stroke-width='80' />
            <line x1='$x2' y1='0' x2='$x2' y2='$areaY' stroke='red' stroke-linecap='square' stroke-width='80' />
            <line x1='0' y1='$y1' x2='$areaX' y2='$y1' stroke='red' stroke-linecap='square' stroke-width='80' />
            <line x1='0' y1='$y2' x2='$areaX' y2='$y2' stroke='red' stroke-linecap='square' stroke-width='80' />
            $overlaps
        </svg> 
    SVG);

        return $area;
    }

    return 0;
}

test(fn($value) => run($value), $testInput, 50);
answer(fn($value) => run($value), $realInput);

//test(fn($value) => run2($value), $testInput, 24);
answer(fn($value) => run2($value), $realInput);