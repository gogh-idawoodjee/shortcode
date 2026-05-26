<?php

declare(strict_types=1);

use GoghIdawoodjee\ShortCode\ShortCode;

// --- Integer encoding ---

test('encodes zero', function () {
    expect(ShortCode::encode(0))->toBe('0');
});

test('decodes zero', function () {
    expect(ShortCode::decode('0'))->toBe(0);
});

test('encode/decode round-trips for small integers', function (int $number) {
    expect(ShortCode::decode(ShortCode::encode($number)))->toBe($number);
})->with([1, 10, 61, 62, 63, 100, 999, 123456, PHP_INT_MAX]);

test('encodes known values', function () {
    expect(ShortCode::encode(1))->toBe('1');
    expect(ShortCode::encode(61))->toBe('Z');
    expect(ShortCode::encode(62))->toBe('10');
    expect(ShortCode::encode(3844))->toBe('100');
});

test('throws on negative number', function () {
    ShortCode::encode(-1);
})->throws(InvalidArgumentException::class, 'negative');

test('throws on empty decode string', function () {
    ShortCode::decode('');
})->throws(InvalidArgumentException::class, 'empty');

test('throws on invalid characters in decode', function () {
    ShortCode::decode('abc!def');
})->throws(InvalidArgumentException::class, 'Invalid character');

// --- UUID encoding ---

test('encode/decode round-trips for UUIDs', function (string $uuid) {
    $encoded = ShortCode::encodeUuid($uuid);
    $decoded = ShortCode::decodeUuid($encoded);

    expect($decoded)->toBe(strtolower($uuid));
})->with([
    '550e8400-e29b-41d4-a716-446655440000',
    '00000000-0000-0000-0000-000000000000',
    'ffffffff-ffff-ffff-ffff-ffffffffffff',
    '6ba7b810-9dad-11d1-80b4-00c04fd430c8',
    '123e4567-e89b-12d3-a456-426614174000',
]);

test('UUID encoding produces shorter string than original', function () {
    $uuid = '550e8400-e29b-41d4-a716-446655440000';
    $encoded = ShortCode::encodeUuid($uuid);

    expect(strlen($encoded))->toBeLessThan(strlen($uuid));
});

test('UUID encoding is URL-safe (alphanumeric only)', function () {
    $uuid = '550e8400-e29b-41d4-a716-446655440000';
    $encoded = ShortCode::encodeUuid($uuid);

    expect($encoded)->toMatch('/^[0-9a-zA-Z]+$/');
});

test('accepts UUIDs without dashes', function () {
    $withDashes = '550e8400-e29b-41d4-a716-446655440000';
    $withoutDashes = '550e8400e29b41d4a716446655440000';

    expect(ShortCode::encodeUuid($withDashes))
        ->toBe(ShortCode::encodeUuid($withoutDashes));
});

test('preserves leading zeros in UUID round-trip', function () {
    $uuid = '00000001-0000-0000-0000-000000000000';
    $encoded = ShortCode::encodeUuid($uuid);
    $decoded = ShortCode::decodeUuid($encoded);

    expect($decoded)->toBe($uuid);
});

test('nil UUID round-trips correctly', function () {
    $nil = '00000000-0000-0000-0000-000000000000';
    expect(ShortCode::decodeUuid(ShortCode::encodeUuid($nil)))->toBe($nil);
});

test('max UUID round-trips correctly', function () {
    $max = 'ffffffff-ffff-ffff-ffff-ffffffffffff';
    expect(ShortCode::decodeUuid(ShortCode::encodeUuid($max)))->toBe($max);
});

test('throws on invalid UUID format', function () {
    ShortCode::encodeUuid('not-a-uuid');
})->throws(InvalidArgumentException::class, 'Invalid UUID');

test('throws on UUID that is too short', function () {
    ShortCode::encodeUuid('550e8400-e29b-41d4-a716');
})->throws(InvalidArgumentException::class, 'Invalid UUID');

test('throws on empty UUID decode string', function () {
    ShortCode::decodeUuid('');
})->throws(InvalidArgumentException::class, 'empty');
