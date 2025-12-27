<?php

namespace LabComposer;

class MathApp
{
    public function sum(int $a, int $b): int
    {
        return $a + $b;
    }

    public function factorial(int $n): int
    {
        if ($n <= 1) {
            return 1;
        }
        return $n * $this->factorial($n - 1);
    }
}
