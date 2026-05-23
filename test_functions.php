<?php
require_once __DIR__ . '/../src/functions.php';

function assert_eq($name, $expected, $actual)
{
    if ($expected === $actual) {
        echo "[OK] $name\n";
        return true;
    }
    echo "[FAIL] $name — ожидается: ";
    var_dump($expected);
    echo " фактическое: ";
    var_dump($actual);
    return false;
}

$allOk = true;

$nums_flat = [1, 2, 3, 1, 4, 5, 3, 2, 6, 7, 7, 8, 8, 9, 2, 5];
$nums_nested = [
    [2, 3, 1, 4],
    [1, 4, 4],
    [5, 3, 2, 6, 7],
    [7, 8, 8, 9, 2, 5],
    1
];

$allOk = assert_eq('user_count non-recursive', 5, user_count($nums_nested, false)) && $allOk;
$allOk = assert_eq('user_count recursive', 19, user_count($nums_nested, true)) && $allOk;
$allOk = assert_eq('user_count flat', 16, user_count($nums_flat, false)) && $allOk;

$allOk = assert_eq('user_sum flat', 73.0, user_sum($nums_flat)) && $allOk;
$allOk = assert_eq('sum_with_array_sum', 73.0, sum_with_array_sum($nums_flat)) && $allOk;

$allOk = assert_eq('count_even nested', 9, count_even($nums_nested)) && $allOk;

// array 1..100
$a = [];
for ($i = 1; $i <= 100; $i++) $a[] = $i;
$b = range(1, 100);
$allOk = assert_eq('1..100 loop length', 100, count($a)) && $allOk;
$allOk = assert_eq('1..100 range length', 100, count($b)) && $allOk;

echo $allOk ? "\nALL TESTS PASSED\n" : "\nSOME TESTS FAILED\n";
