<?php

namespace App\Support;

use Closure;

class SchemaMarkupHelper
{
    /**
     * Validation rule callback allowing valid JSON or <script type="application/ld+json"> blocks.
     */
    public static function validationRule(): Closure
    {
        return static function (string $attribute, mixed $value, Closure $fail): void {
            $trimmed = trim((string) $value);
            if ($trimmed === '') {
                return;
            }

            if (stripos($trimmed, '<script') !== false) {
                return;
            }

            json_decode($trimmed, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $fail('The schema markup must be valid JSON or a <script type="application/ld+json"> block.');
            }
        };
    }

    /**
     * Render stored schema markup as HTML <script type="application/ld+json"> tag(s).
     */
    public static function render(?string $raw, string $scope = 'page'): string
    {
        $trimmed = trim((string) $raw);
        if ($trimmed === '') {
            return '';
        }

        if (stripos($trimmed, '<script') !== false) {
            return preg_replace(
                '/<script\b(?![^>]*data-dynamic-schema)/i',
                '<script data-dynamic-schema="' . e($scope) . '"',
                $trimmed
            ) ?? $trimmed;
        }

        $safeJson = str_replace('</script>', '<\/script>', $trimmed);

        return '<script type="application/ld+json" data-dynamic-schema="' . e($scope) . '">' . "\n" . $safeJson . "\n</script>";
    }
}
