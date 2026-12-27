<?php

if (! function_exists('lroute')) {
    /**
     * URL laluan pemasaran dalam bahasa semasa, atau dalam bahasa yang diberi.
     */
    function lroute(string $name, array $parameters = [], ?string $locale = null): string
    {
        return route(($locale ?? app()->getLocale()).'.'.$name, $parameters);
    }
}
