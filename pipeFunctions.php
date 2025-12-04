<?php

function toInt(mixed $i): int
{
    return (int) $i;
}

function test(callable $fn, mixed $value, mixed $answer): void
{
    $testRes = $value |> $fn(...);
    if ($testRes === $answer) {
        echo "Test Passed\n";
    } else {
        echo "Test Failed: $testRes !== 3\n";
        exit(1);
    }
}

function answer(callable $fn, mixed $value): void
{
    $res = $value |> $fn(...);
    echo "Answer: $res\n";
}