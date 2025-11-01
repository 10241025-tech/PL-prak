<?php
class Sanitizer
{
    public static function text($value)
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    public static function email($value)
    {
        return filter_var(trim($value), FILTER_SANITIZE_EMAIL);
    }

    public static function name($value)
    {
        return preg_replace('/[^a-zA-Z\s]/', '', trim($value));
    }

    public static function phone($value)
    {
        return preg_replace('/[^0-9+]/', '', trim($value));
    }
}
