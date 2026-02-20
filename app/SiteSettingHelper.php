<?php

if (!function_exists('siteSetting')) {

    function siteSetting($key = null)
    {
        $path = storage_path('app/siteSetting.json');

        if (!file_exists($path)) {
            return null;
        }

        $settings = json_decode(file_get_contents($path), true);

        if ($key) {
            return $settings[$key] ?? null;
        }

        return $settings;
    }
}

