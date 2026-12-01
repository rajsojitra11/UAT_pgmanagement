<?php

namespace App\Traits;

trait NormalizesDisplayDates
{
    protected function normalizeDisplayDates(array $fields): void
    {
        $normalized = [];

        foreach ($fields as $field) {
            $value = $this->input($field);

            if ($value === null || $value === '') {
                continue;
            }

            $parsed = parseDisplayDate($value);

            if ($parsed !== null) {
                $normalized[$field] = $parsed;
            }
        }

        if ($normalized !== []) {
            $this->merge($normalized);
        }
    }
}
