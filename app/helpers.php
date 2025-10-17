<?php

if (!function_exists('badge')) {
    function badge($text, $type = 'primary')
    {
        return '<span class="badge bg-' . $type . '">' . $text . '</span>';
    }
}
