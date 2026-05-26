<?php

declare(strict_types=1);

namespace GoghIdawoodjee\ShortCode\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string encode(int $number)
 * @method static int decode(string $code)
 * @method static string encodeUuid(string $uuid)
 * @method static string decodeUuid(string $code)
 *
 * @see \GoghIdawoodjee\ShortCode\ShortCode
 */
class ShortCode extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'shortcode';
    }
}
