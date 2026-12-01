<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TokenRevocationControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_logout_returns_401_without_access_token(): void
    {
        $this->postJson('/api/logout')->assertUnauthorized();
    }
}
