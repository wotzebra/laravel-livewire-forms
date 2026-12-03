<?php

use Illuminate\Support\Collection;
use PeterColes\Countries\CountriesFacade;

if (! function_exists('getCountryList')) {
    function getCountryList(bool $reverse = false): Collection
    {
        return CountriesFacade::lookup(app()->getLocale(), $reverse)
            ->sort();
    }
}

if (! function_exists('getCountryName')) {
    function getCountryName(string $code)
    {
        return getCountryList()
            ->get($code);
    }
}

if (! function_exists('getCountryCode')) {
    function getCountryCode(string $name)
    {
        return getCountryList(true)
            ->get($name);
    }
}

if (! function_exists('livewireFormsTrans')) {
    /**
     * The app's own `form.{key}` translation when it has one, otherwise the text this
     * package ships in `livewire-forms::form.{key}`.
     */
    function livewireFormsTrans(string $key, array $replace = [], ?string $locale = null): string
    {
        $appKey = "form.{$key}";
        $line = __($appKey, $replace, $locale);

        if (is_string($line) && $line !== '' && $line !== $appKey) {
            return $line;
        }

        return __("livewire-forms::form.{$key}", $replace, $locale);
    }
}
