<?php

declare(strict_types=1);

namespace LaravelExamples\MacroableExtensions\Tests;

use LaravelExamples\MacroableExtensions\ReportLabels;
use Illuminate\Support\Traits\Macroable;
use PHPUnit\Framework\TestCase;

final class ReportLabelsTest extends TestCase
{
    public function test_registers_the_batch_formatter(): void
    {
        try {
            ReportLabels::register();
            self::assertSame('Batch 0017', ReportLabels::batch(17));
        } finally {
            ReportLabels::flushMacros();
        }
    }
}
