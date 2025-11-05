<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TransformsRequest as TransformsRequest;

class ConvertModelAndCodeToUpperCase extends TransformsRequest
{
    protected function transform($key, $value) {
        $converts = ['attribute_code', 'code', 'model', 'short_name'];
        return (in_array($key, $converts)) ? mb_strtoupper($value, "UTF-8") : $value;
    }
}
