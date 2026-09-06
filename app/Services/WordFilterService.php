<?php

namespace App\Services;

class WordFilterService
{
    private static array $blockedWords = [
        'anjing', 'bangsat', 'babi', 'goblok', 'goblog', 'tolol', 'bodoh',
        'kampret', 'kontol', 'memek', 'ngentot', 'pentil', 'pukimak',
        'sialan', 'tai', 'bajingan', 'brengsek', 'keparat', 'laknat',
        'setan', 'iblis', 'haram', 'jahat', 'busuk', 'kotor', 'najis',
        'gila', 'edan', 'waria', 'bencong', 'banci', 'cupu', 'norak',
        'jelek', 'buruk', 'bosok', 'arsing',
    ];

    public static function containsProfanity(string $text): bool
    {
        $text = strtolower($text);

        foreach (self::$blockedWords as $word) {
            if (str_contains($text, $word)) {
                return true;
            }
        }

        return false;
    }

    public static function filter(string $text): string
    {
        $text = strtolower($text);

        foreach (self::$blockedWords as $word) {
            $replacement = str_repeat('*', strlen($word));
            $text = str_replace($word, $replacement, $text);
        }

        return $text;
    }

    public static function getBlockedWords(): array
    {
        return self::$blockedWords;
    }
}
