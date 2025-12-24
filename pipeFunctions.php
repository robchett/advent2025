<?php

function toInt(mixed $i): int
{
    return (int)$i;
}

function filter(array $arr): array
{
    return array_filter($arr);
}

function debuglog(mixed $value): mixed
{
    print_r($value);
    return $value;
}

function test(callable $fn, mixed $value, mixed $answer): void
{
    $testRes = $value |> $fn(...);
    if ($testRes === $answer) {
        echo "Test Passed\n";
    } else {
        echo "\nTest Failed: " . print_r($testRes, true) . " !== " . print_r($answer, true) . "\n";
        exit(1);
    }
}

function answer(callable $fn, mixed $value): void
{
    $res = $value |> $fn(...);
    echo "\nAnswer: " . print_r($res, true) . "\n";
}

class Exploder
{
    public function __construct(protected string $separator)
    {

    }

    /** @return list<string> */
    public function __invoke(string $str): array
    {
        return explode($this->separator, $str);
    }
}

class Imploder
{
    public function __construct(protected string $joiner)
    {

    }

    public function __invoke(array $in): string
    {
        return implode($this->joiner, $in);
    }
}

class Filter
{
    public function __construct(protected $callable = null)
    {
    }

    public function __invoke(array $array): array
    {
        return array_filter($array, $this->callable);
    }
}

class Mapper
{
    public function __construct(protected $callable)
    {
    }

    public function __invoke(array $array): array
    {
        return array_map($this->callable, $array);
    }
}

class Replacer
{
    public function __construct(protected string|array $from, protected string|array $to)
    {
    }

    public function __invoke(string $input): string
    {
        return str_replace($this->from, $this->to, $input);
    }
}


/**
 * Gaussian elimination
 * @param array $A matrix
 * @param array $x vector
 * @return array    solution vector
 */
function GaussianElimination($A, $x)
{

    # Just make a single matrix
    for ($i = 0; $i < count($A); $i++) {
        $A[$i][] = $x[$i];
    }

    $n = count($A);

    for ($i = 0; $i < $n; $i++) {
        # Search for maximum in this column
        $maxEl = abs($A[$i][$i]);
        $maxRow = $i;
        for ($k = $i + 1; $k < $n; $k++) {
            if (abs($A[$k][$i]) > $maxEl) {
                $maxEl = abs($A[$k][$i]);
                $maxRow = $k;
            }
        }


        # Swap maximum row with current row (column by column)
        for ($k = $i; $k < $n + 1; $k++) {
            $tmp = $A[$maxRow][$k];
            $A[$maxRow][$k] = $A[$i][$k];
            $A[$i][$k] = $tmp;
        }

        # Make all rows below this one 0 in current column
        for ($k = $i + 1; $k < $n; $k++) {
            $c = -$A[$k][$i] / $A[$i][$i];
            for ($j = $i; $j < $n + 1; $j++) {
                if ($i == $j) {
                    $A[$k][$j] = 0;
                } else {
                    $A[$k][$j] += $c * $A[$i][$j];
                }
            }
        }
    }

    # Solve equation Ax=b for an upper triangular matrix $A
    $x = array_fill(0, $n, 0);
    for ($i = $n - 1; $i > -1; $i--) {
        $x[$i] = $A[$i][$n] / $A[$i][$i];
        for ($k = $i - 1; $k > -1; $k--) {
            $A[$k][$n] -= $A[$k][$i] * $x[$i];
        }
    }

    return $x;
}
