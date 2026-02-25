<?php

namespace App\Services;

class SluggableService
{
    public static function mySlugMethod(string $string, string $separator = '-'): string
    {
        // Convert the string to ensure we're working with a clean value
        $string = (string)trim($string);

        // If the string is purely numeric, prefix it to avoid issues
        if (is_numeric($string)) {
            $string = 'n_' . $string;
        }

        $string = mb_strtolower($string, "UTF-8");

        $string = preg_replace("/[^a-z0-9_\sءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]#u/", "", $string);

        $string = preg_replace("/[\s-]+/", " ", $string);

        $string = preg_replace("/[\s_]/", '_', $string);

        $string = str_replace(['%', '<', '>', '!', '@', '$', ',', '?', '/', '\\', '&', '#', '.'], '_', $string);

        return $string;
    }
}
