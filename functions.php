<?php
// Общие функции для демонстрации и тестов

function user_count(array $arr, bool $recursive = false): int
{
    if (!$recursive) {
        return count($arr);
    }

    $count = 0;
    foreach ($arr as $item) {
        if (is_array($item)) {
            $count += user_count($item, true);
        } else {
            $count++;
        }
    }
    return $count;
}

function user_sum(array $arr): float
{
    $sum = 0;
    foreach ($arr as $item) {
        if (is_array($item)) {
            $sum += user_sum($item);
        } elseif (is_numeric($item)) {
            $sum += $item;
        }
    }
    return $sum;
}

function sum_with_array_sum(array $arr): float
{
    return array_sum($arr);
}

function count_even(array $arr): int
{
    $count = 0;
    foreach ($arr as $item) {
        if (is_array($item)) {
            $count += count_even($item);
        } elseif (is_int($item) || ctype_digit((string)$item)) {
            if ($item % 2 === 0) {
                $count++;
            }
        }
    }
    return $count;
}
