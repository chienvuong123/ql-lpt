<?php

use Illuminate\Support\Str;

if (!function_exists('getCellClass')) {
    function getCellClass($value) {
        if ($value === null || $value === '') return 'text-cell';
        if (is_numeric($value)) return 'number-cell';
        if (preg_match('/^\d{1,2}\/\d{1,2}\/\d{4}$/', $value)) return 'date-cell';
        return 'text-cell';
    }
}