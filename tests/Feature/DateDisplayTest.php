<?php

it('formats database dates using the configured display format', function () {
    expect(formatDisplayDate('2026-12-31'))->toBe('31-12-2026')
        ->and(formatDisplayDate('31-12-2026'))->toBe('31-12-2026')
        ->and(formatDisplayDate(null))->toBe('-')
        ->and(formatDisplayDate(null, ''))->toBe('');
});

it('normalizes display dates for database storage', function () {
    expect(parseDisplayDate('31-12-2026'))->toBe('2026-12-31')
        ->and(parseDisplayDate('31/12/2026'))->toBe('2026-12-31')
        ->and(parseDisplayDate('2026-12-31'))->toBe('2026-12-31')
        ->and(parseDisplayDate(''))->toBeNull()
        ->and(parseDisplayDate(null))->toBeNull();
});
