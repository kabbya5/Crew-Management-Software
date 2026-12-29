<?php

if (!function_exists('status_label')) {
    function status_label($status): string
    {
        return ucwords(str_replace('_', ' ', $status ?? ''));
    }
}