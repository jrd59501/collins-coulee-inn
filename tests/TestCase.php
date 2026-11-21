<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Runs before every test
    protected function setUp(): void
    {
        parent::setUp();

        // Tests don't build the CSS and JS, so tell the pages not to look for them
        $this->withoutVite();
    }
}
