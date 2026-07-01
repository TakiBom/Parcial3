<?php

class Sanitizador
{
    public static function texto($dato)
    {
        return trim(htmlspecialchars($dato, ENT_QUOTES, 'UTF-8'));
    }

    public static function titulo($dato)
    {
        $dato = strtolower(trim($dato));
        return ucwords($dato);
    }

    public static function correo($correo)
    {
        return filter_var(trim($correo), FILTER_SANITIZE_EMAIL);
    }

    public static function numero($numero)
    {
        return filter_var($numero, FILTER_SANITIZE_NUMBER_INT);
    }
}