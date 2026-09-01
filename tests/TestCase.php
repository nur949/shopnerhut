<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();

        \App\Models\Setting::flushCache();
        if (function_exists('cacheMemo')) {
            cacheMemo()->flush();
        }
        cache()->flush();
    }
}
