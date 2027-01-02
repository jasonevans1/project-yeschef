<?php

declare(strict_types=1);

use App\Services\QuantityFormatter;

it('formats zero point five as one half unicode fraction', function () {
    expect(QuantityFormatter::format(0.5))->toBe('½');
});

it('formats zero point two five as one quarter unicode fraction', function () {
    expect(QuantityFormatter::format(0.25))->toBe('¼');
});

it('formats zero point three three three as one third unicode fraction', function () {
    expect(QuantityFormatter::format(0.333))->toBe('⅓');
});

it('formats zero point seven five as three quarters unicode fraction', function () {
    expect(QuantityFormatter::format(0.75))->toBe('¾');
});

it('formats zero point six six seven as two thirds unicode fraction', function () {
    expect(QuantityFormatter::format(0.667))->toBe('⅔');
});

it('formats one point five as mixed number one and one half', function () {
    expect(QuantityFormatter::format(1.5))->toBe('1½');
});

it('formats two point three three three as mixed number two and one third', function () {
    expect(QuantityFormatter::format(2.333))->toBe('2⅓');
});

it('formats whole numbers without fraction part', function () {
    expect(QuantityFormatter::format(2.0))->toBe('2');
    expect(QuantityFormatter::format(3.0))->toBe('3');
});

it('formats zero point one two five as one eighth', function () {
    expect(QuantityFormatter::format(0.125))->toBe('⅛');
});

it('formats zero point eight seven five as seven eighths', function () {
    expect(QuantityFormatter::format(0.875))->toBe('⅞');
});

it('returns decimal string for values that do not map to clean fractions', function () {
    expect(QuantityFormatter::format(0.1))->toBe('0.1');
});

it('returns null for null input', function () {
    expect(QuantityFormatter::format(null))->toBeNull();
});

it('handles floating point imprecision near fraction boundaries', function () {
    expect(QuantityFormatter::format(0.4999999))->toBe('½');
    expect(QuantityFormatter::format(0.2499999))->toBe('¼');
    expect(QuantityFormatter::format(0.7499999))->toBe('¾');
});

it('formats a fraction exactly at the tolerance above a whole number as a decimal', function () {
    expect(QuantityFormatter::format(0.02))->toBe('0.02');
});

it('formats a value slightly above an eighth step as that fraction', function () {
    expect(QuantityFormatter::format(0.51))->toBe('½');
});

it('parses quantity strings to floats', function (string $input, float $expected) {
    expect(QuantityFormatter::parse($input))->toBe($expected);
})->with([
    'unicode fraction' => ['½', 0.5],
    'whole number with unicode fraction' => ['1½', 1.5],
    'whole number and space before a unicode fraction' => ['1 ½', 1.5],
    'ascii fraction' => ['3/4', 0.75],
    'spaces around the slash' => ['1 / 2', 0.5],
    'mixed number' => ['2 1/4', 2.25],
    'decimal' => ['1.25', 1.25],
    'trailing null byte is trimmed' => ["2\0", 2.0],
    'null byte before a unicode fraction is trimmed' => ["1\0½", 1.5],
    'null byte before a denominator is trimmed' => ["1/\0".'2', 0.5],
]);

it('returns null for input that is not a quantity', function (?string $input) {
    expect(QuantityFormatter::parse($input))->toBeNull();
})->with([
    'null' => [null],
    'empty string' => [''],
    'whitespace only' => ['   '],
    'words' => ['a pinch'],
    'zero denominator' => ['1/0'],
    'non-numeric denominator' => ['1/a'],
    'non-numeric numerator' => ['a/2'],
    'missing numerator' => ['/2'],
    'non-numeric numerator in a mixed number' => ['1 a/2'],
    'non-numeric whole part' => ['a 1/2'],
    'too many numbers before the slash' => ['1 2 1/2'],
    'more than one slash' => ['1/2/3'],
    'text after an ascii fraction' => ['1/2 cup'],
    'text before a unicode fraction' => ['about ½'],
    'text before a unicode mixed number' => ['about 1½'],
]);

it('converts every unicode fraction to its value', function (string $input, float $expected) {
    expect(QuantityFormatter::parse($input))->toBe($expected);
})->with([
    ['⅛', 0.125],
    ['¼', 0.25],
    ['⅓', 1 / 3],
    ['⅜', 0.375],
    ['½', 0.5],
    ['⅝', 0.625],
    ['⅔', 2 / 3],
    ['¾', 0.75],
    ['⅞', 0.875],
]);

it('formats three eighths and five eighths as unicode fractions', function () {
    expect(QuantityFormatter::format(0.375))->toBe('⅜');
    expect(QuantityFormatter::format(0.625))->toBe('⅝');
});
