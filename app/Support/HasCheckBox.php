<?php

namespace App\Support;

use function App\str_replace;

trait HasCheckBox
{
    protected function extractCheckedIds($bag, string $prefix): array
    {
        return collect($bag)
            ->filter(fn ($value, $key) =>
                str_starts_with($key, $prefix) && $value === true
            )
            ->keys()
            ->map(fn ($key) => (int) str_replace($prefix, '', $key))
            ->toArray();
    }
}
