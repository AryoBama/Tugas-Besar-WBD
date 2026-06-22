<?php

namespace App\Utils;

class Validator{

    /**
     * @return true if valid
     */
    public static function validateStringLength(string $str, ?int $min = null, ?int $max = null): bool {

        if(!isset($min)) {
            return strlen($str) >= $min;
        }

        if(!isset($max)) {
            return strlen($str) <= $max;
        }
        return true;
    }

}