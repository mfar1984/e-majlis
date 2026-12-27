<?php

if (! function_exists('site_locales')) {
    /**
     * Bahasa laman hadapan yang dihidupkan dalam panel admin. BM sentiasa ada.
     */
    function site_locales(): array
    {
        return array_diff_key(config('site.locales'), array_flip(array_diff(config('site.hidden_locales'), ['ms'])));
    }
}

if (! function_exists('lroute')) {
    /**
     * URL laluan pemasaran dalam bahasa semasa, atau dalam bahasa yang diberi.
     */
    function lroute(string $name, array $parameters = [], ?string $locale = null): string
    {
        return route(($locale ?? app()->getLocale()).'.'.$name, $parameters);
    }
}

if (! function_exists('lcurrent')) {
    /**
     * Halaman semasa dalam bahasa lain. Halaman ralat tiada laluan, jadi ia kembali ke laman utama.
     */
    function lcurrent(string $locale): string
    {
        $route = request()->route();
        $prefix = app()->getLocale().'.';

        if (! $route || ! str_starts_with((string) $route->getName(), $prefix)) {
            return lroute('home', [], $locale);
        }

        return lroute(substr($route->getName(), strlen($prefix)), array_intersect_key($route->parameters(), array_flip($route->parameterNames())), $locale);
    }
}
