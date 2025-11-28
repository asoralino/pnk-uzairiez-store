<?php

namespace App\Helpers;

class ColorHelper
{
    /**
     * Convert hex color code to color name
     */
    public static function hexToColorName($hex)
    {
        // Remove # if present
        $hex = ltrim($hex, '#');

        // Color mapping
        $colors = [
            '000000' => 'Black',
            'FFFFFF' => 'White',
            'FF0000' => 'Red',
            'FF69B4' => 'Pink',
            '0000FF' => 'Blue',
            '00FFFF' => 'Cyan',
            '00FF00' => 'Lime',
            '008000' => 'Green',
            'FFFF00' => 'Yellow',
            'FFA500' => 'Orange',
            '800080' => 'Purple',
            'FFC0CB' => 'Light Pink',
            'FFD700' => 'Gold',
            'C0C0C0' => 'Silver',
            '808080' => 'Gray',
            'A52A2A' => 'Brown',
            '8B4513' => 'Saddle Brown',
            'F5F5DC' => 'Beige',
            'DEB887' => 'Tan',
            'FF6347' => 'Tomato',
            'FF4500' => 'Orange Red',
            'DC143C' => 'Crimson',
            '4169E1' => 'Royal Blue',
            '1E90FF' => 'Dodger Blue',
            '87CEEB' => 'Sky Blue',
            '00CED1' => 'Dark Turquoise',
            '9370DB' => 'Medium Purple',
            'BA55D3' => 'Medium Orchid',
            'FF1493' => 'Deep Pink',
            '32CD32' => 'Lime Green',
            '7FFF00' => 'Chartreuse',
        ];

        // Normalize hex
        $hex = strtoupper($hex);

        // Check if exact match exists
        if (isset($colors[$hex])) {
            return $colors[$hex];
        }

        // If already a color name (no hex characters), return as is
        if (!ctype_xdigit($hex)) {
            return ucfirst($hex);
        }

        // Find closest color match
        $minDistance = PHP_INT_MAX;
        $closestColor = 'Unknown';

        foreach ($colors as $colorHex => $colorName) {
            $distance = self::colorDistance($hex, $colorHex);
            if ($distance < $minDistance) {
                $minDistance = $distance;
                $closestColor = $colorName;
            }
        }

        return $closestColor;
    }

    /**
     * Calculate color distance using RGB values
     */
    private static function colorDistance($hex1, $hex2)
    {
        $rgb1 = self::hexToRgb($hex1);
        $rgb2 = self::hexToRgb($hex2);

        return sqrt(
            pow($rgb1['r'] - $rgb2['r'], 2) +
            pow($rgb1['g'] - $rgb2['g'], 2) +
            pow($rgb1['b'] - $rgb2['b'], 2)
        );
    }

    /**
     * Convert hex to RGB
     */
    private static function hexToRgb($hex)
    {
        $hex = str_pad($hex, 6, '0', STR_PAD_LEFT);

        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2))
        ];
    }

    /**
     * Get color hex from color name (reverse lookup)
     */
    public static function colorNameToHex($colorName)
    {
        $colors = [
            'Black' => '#000000',
            'White' => '#FFFFFF',
            'Red' => '#FF0000',
            'Pink' => '#FF69B4',
            'Blue' => '#0000FF',
            'Cyan' => '#00FFFF',
            'Lime' => '#00FF00',
            'Green' => '#008000',
            'Yellow' => '#FFFF00',
            'Orange' => '#FFA500',
            'Purple' => '#800080',
            'Light Pink' => '#FFC0CB',
            'Gold' => '#FFD700',
            'Silver' => '#C0C0C0',
            'Gray' => '#808080',
            'Brown' => '#A52A2A',
            'Saddle Brown' => '#8B4513',
            'Beige' => '#F5F5DC',
            'Tan' => '#DEB887',
        ];

        return $colors[$colorName] ?? '#808080';
    }
}
