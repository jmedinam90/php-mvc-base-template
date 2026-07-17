<?php

namespace app\helpers;

class ValidationHelper
{
    public static function isInt($v)
    {
        return filter_var($v, FILTER_VALIDATE_INT) !== false;
    }

    public static function isText($v)
    {
        $v = trim((string) $v);

        if ($v === "") {
            return false;
        }

        return (bool) preg_match('/^[\p{L}\p{N}\s\.\,\-\_\#\/\(\)]+$/u', $v);
    }

    public static function isDateSql($v)
    {
        $v = trim((string) $v);

        if ($v === "") {
            return false;
        }

        $d = \DateTime::createFromFormat('Y-m-d', $v);
        return $d && $d->format('Y-m-d') === $v;
    }

    public static function isDateTime($v)
    {
        $v = trim((string) $v);

        if ($v === "") {
            return false;
        }

        $d = \DateTime::createFromFormat('Y-m-d H:i:s', $v);
        return $d && $d->format('Y-m-d H:i:s') === $v;
    }
}
