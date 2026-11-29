<?php

namespace Tests\Feature;

use Tests\TestCase;

class IndiaLocalizationTest extends TestCase
{
    public function testIndiaLocalizationDefaults(): void
    {
        // Assert timezone is Asia/Kolkata
        $this->assertEquals('Asia/Kolkata', config('app.timezone'));

        // Assert Currency is INR and Symbol is ₹
        $this->assertEquals('INR', config('app.currency'));
        $this->assertEquals('₹', config('app.currency_symbol'));
    }
}
