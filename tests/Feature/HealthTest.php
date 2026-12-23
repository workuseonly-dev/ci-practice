<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_is_503_when_database_is_down(): void
    {
        DB::shouldReceive('select')->once()->andThrow(new RuntimeException('database is down'));

        $this->get('/health')->assertStatus(503);
    }

    // YOUR TEST: /health returns 200 when the database answers
   public function test_health_is_200_when_database_answers(): void
  {
	$this->get('/health')->assertStatus(200);
  }
}

