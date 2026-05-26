<?php

declare(strict_types=1);

namespace GoghIdawoodjee\ShortCode;

use InvalidArgumentException;

final class ShortCode
{
    private const string ALPHABET = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const int BASE = 62;

    /**
     * Encode a non-negative integer to a Base62 string.
     *
     * @param int $number Must be >= 0
     * @return string Base62-encoded string
     *
     * @throws InvalidArgumentException If the number is negative
     */
    public static function encode(int $number): string
    {
        if ($number < 0) {
            throw new InvalidArgumentException('Cannot encode a negative number.');
        }

        if ($number === 0) {
            return self::ALPHABET[0];
        }

        $code = '';
        while ($number > 0) {
            $remainder = $number % self::BASE;
            $code = self::ALPHABET[$remainder] . $code;
            $number = intdiv($number, self::BASE);
        }

        return $code;
    }

    /**
     * Decode a Base62 string back to the original integer.
     *
     * @param string $code Base62-encoded string
     * @return int The decoded integer
     *
     * @throws InvalidArgumentException If the string contains invalid characters
     */
    public static function decode(string $code): int
    {
        if ($code === '') {
            throw new InvalidArgumentException('Cannot decode an empty string.');
        }

        $length = strlen($code);
        $number = 0;

        for ($i = 0; $i < $length; $i++) {
            $pos = strpos(self::ALPHABET, $code[$i]);
            if ($pos === false) {
                throw new InvalidArgumentException("Invalid character '{$code[$i]}' in Base62 string.");
            }
            $number = $number * self::BASE + $pos;
        }

        return $number;
    }

    /**
     * Encode a UUID string to a compact Base62 string.
     *
     * Accepts UUIDs with or without dashes.
     *
     * @param string $uuid A UUID string (e.g. '550e8400-e29b-41d4-a716-446655440000')
     * @return string Base62-encoded string (~22 chars)
     *
     * @throws InvalidArgumentException If the UUID format is invalid
     */
    public static function encodeUuid(string $uuid): string
    {
        $hex = str_replace('-', '', $uuid);

        if (!ctype_xdigit($hex) || strlen($hex) !== 32) {
            throw new InvalidArgumentException("Invalid UUID: '{$uuid}'");
        }

        $decimal = '0';
        $length = strlen($hex);

        for ($i = 0; $i < $length; $i++) {
            $decimal = bcmul($decimal, '16');
            $decimal = bcadd($decimal, (string) hexdec($hex[$i]));
        }

        return self::encodeBigInt($decimal);
    }

    /**
     * Decode a Base62 string back to a UUID string (with dashes).
     *
     * @param string $code Base62-encoded UUID
     * @return string UUID in 8-4-4-4-12 format
     *
     * @throws InvalidArgumentException If the string contains invalid characters
     */
    public static function decodeUuid(string $code): string
    {
        if ($code === '') {
            throw new InvalidArgumentException('Cannot decode an empty string.');
        }

        $decimal = self::decodeBigInt($code);

        $hex = '';
        while (bccomp($decimal, '0') === 1) {
            $remainder = bcmod($decimal, '16');
            $hex = dechex((int) $remainder) . $hex;
            $decimal = bcdiv($decimal, '16', 0);
        }

        $hex = str_pad($hex, 32, '0', STR_PAD_LEFT);

        return substr($hex, 0, 8) . '-' .
            substr($hex, 8, 4) . '-' .
            substr($hex, 12, 4) . '-' .
            substr($hex, 16, 4) . '-' .
            substr($hex, 20, 12);
    }

    private static function encodeBigInt(string $decimal): string
    {
        if ($decimal === '0') {
            return self::ALPHABET[0];
        }

        $code = '';
        while (bccomp($decimal, '0') === 1) {
            $remainder = bcmod($decimal, (string) self::BASE);
            $code = self::ALPHABET[(int) $remainder] . $code;
            $decimal = bcdiv($decimal, (string) self::BASE, 0);
        }

        return $code;
    }

    private static function decodeBigInt(string $code): string
    {
        $decimal = '0';
        $length = strlen($code);

        for ($i = 0; $i < $length; $i++) {
            $pos = strpos(self::ALPHABET, $code[$i]);
            if ($pos === false) {
                throw new InvalidArgumentException("Invalid character '{$code[$i]}' in Base62 string.");
            }
            $decimal = bcmul($decimal, (string) self::BASE);
            $decimal = bcadd($decimal, (string) $pos);
        }

        return $decimal;
    }
}
