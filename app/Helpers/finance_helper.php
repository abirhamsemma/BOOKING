<?php

if (!function_exists('format_money')) {
    function format_money($value) {
        if (is_string($value)) {
            // Remove commas and convert to float
            $value = str_replace(',', '', $value);
        }
        
        if (is_numeric($value)) {
            return number_format(floatval($value), 2);
        }
        
        return '0.00';
    }
}