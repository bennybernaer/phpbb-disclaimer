<?php
namespace bennybernaer\disclaimer;

/** Read global content or select a legacy entry without modifying stored data. */
final class content
{
    public static function read(string $json, string $default_lang): array
    {
        $data = json_decode($json, true);
        if (!is_array($data)) {
            return [];
        }
        if (array_key_exists('global', $data)) {
            return self::valid($data['global']) ? $data['global'] : [];
        }
        if (self::valid($data[$default_lang] ?? null)) {
            return $data[$default_lang];
        }
        foreach ($data as $entry) {
            if (self::valid($entry)) {
                return $entry;
            }
        }
        return [];
    }

    private static function valid($entry): bool
    {
        return is_array($entry) && isset($entry['title'], $entry['body'])
            && is_string($entry['title']) && is_string($entry['body'])
            && trim($entry['title']) !== '' && trim($entry['body']) !== '';
    }
}
