<?php

declare(strict_types=1);

namespace MyFlash\LabelKit\Tests;

use MyFlash\LabelKit\Enums\Paper;
use MyFlash\LabelKit\Presets\A4Presets;
use PHPUnit\Framework\TestCase;

final class A4PresetsTest extends TestCase
{
    public function test_all_presets_fit_a4(): void
    {
        foreach (A4Presets::all() as $preset) {
            $preset->validate(Paper::A4);
        }

        $this->addToAssertionCount(3);
    }

    public function test_presets_have_the_expected_grids(): void
    {
        $this->assertSame(24, A4Presets::threeByEight()->perPage());
        $this->assertSame(40, A4Presets::fourByTen()->perPage());
        $this->assertSame(65, A4Presets::fiveByThirteen()->perPage());
    }
}
