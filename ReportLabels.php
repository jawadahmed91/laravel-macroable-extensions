<?php

declare(strict_types=1);

namespace LaravelExamples\MacroableExtensions;

use Illuminate\Support\Traits\Macroable;

final class ReportLabels
{
    use Macroable;

    public static function register(): void
    {
        self::macro('batch', static fn (int $number): string => sprintf('Batch %04d', $number));
    }
}
