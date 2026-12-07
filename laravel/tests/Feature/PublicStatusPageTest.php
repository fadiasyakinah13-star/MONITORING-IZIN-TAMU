<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicStatusPageTest extends TestCase
{
    public function test_status_lookup_page_loads_without_a_booking_result(): void
    {
        $this->get('/cek-status')->assertOk();
    }
}
