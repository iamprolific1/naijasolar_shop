<?php
declare(strict_types=1);

namespace NaijaSolarShop\Services;

final class WhatsAppNumber
{
    public static function normalize(string $input): ?string
    {
        $input = trim($input);
        if ($input === '' || strlen($input) > 40 || !preg_match('/^\+?[0-9().\s-]+$/D', $input)) return null;
        $digits = preg_replace('/\D+/', '', $input) ?? '';
        if (strlen($digits) === 11 && str_starts_with($digits, '0')) $digits = '234' . substr($digits, 1);
        if (strlen($digits) < 8 || strlen($digits) > 15 || $digits[0] === '0') return null;
        if (!str_starts_with($input, '+') && !str_starts_with($digits, '234')) return null;
        return $digits;
    }
}
