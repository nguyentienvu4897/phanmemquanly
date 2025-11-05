<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;

class TrimStrings extends Middleware
{

    protected $except = [
        'password',
        'password_confirmation',
    ];

    protected function transform($key, $value) {
        if (in_array($key, $this->except, true) || !is_string($value)) {
            return $value;
        }

        return trim(preg_replace("/\s+/", " ", $value));
    }
}
