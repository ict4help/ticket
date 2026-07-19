<?php

namespace App\Helpers;

class EmailHelper
{
    public static function implodeIfArray($value): ?string
    {
        return is_array($value)
            ? implode(',', array_filter($value))
            : $value;
    }
}