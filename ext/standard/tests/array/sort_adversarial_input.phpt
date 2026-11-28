--TEST--
sort() stays O(n log n) on an input crafted against quicksort pivots
--FILE--
<?php

final class Adversary
{
    private array $values;
    private int $next = 0;
    private int $focus = 0;

    public function __construct(int $size)
    {
        $this->values = array_fill(0, $size, null);
    }

    public function compare(int $a, int $b): int
    {
        if ($a === $b) {
            return 0;
        }
        $frozenA = $this->values[$a] !== null;
        $frozenB = $this->values[$b] !== null;
        if (!$frozenA && !$frozenB) {
            if ($a === $this->focus) {
                $this->values[$a] = $this->next++;
                $frozenA = true;
            } else {
                $this->values[$b] = $this->next++;
                $frozenB = true;
            }
        }
        if (!$frozenA) {
            $this->focus = $a;
        } elseif (!$frozenB) {
            $this->focus = $b;
        }
        return ($this->values[$a] ?? PHP_INT_MAX) <=> ($this->values[$b] ?? PHP_INT_MAX);
    }

    public function values(): array
    {
        foreach ($this->values as $index => $value) {
            $this->values[$index] ??= $this->next++;
        }
        return $this->values;
    }
}

$size = 3000;
$adversary = new Adversary($size);
$indexes = range(0, $size - 1);
usort($indexes, [$adversary, 'compare']);
$input = $adversary->values();

$comparisons = 0;
usort($input, function (int $a, int $b) use (&$comparisons): int {
    $comparisons++;
    return $a <=> $b;
});

var_dump($input === range(0, $size - 1));
var_dump($comparisons < 10 * $size * log($size, 2));

?>
--EXPECT--
bool(true)
bool(true)
