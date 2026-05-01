<?php

function sumNumbers(int $a, int $b): int
{
    return $a + $b;
}

if (sumNumbers(2, 3) !== 5) {
    echo "Test failed";
    exit(1);
}

echo "Test passed";
