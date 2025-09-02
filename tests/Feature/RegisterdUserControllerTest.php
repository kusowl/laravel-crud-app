<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RegisterdUserControllerTest extends TestCase
{
    /**
     * @test
     */
    #[Test]
    public function the_register_page_is_accessible()
    {
        $this->get('/register')->assertStatus(200);
    }

    /**
     * @test
     */
    #[Test]
    public function the_create_method_returns_the_registration_view()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
    }

    // Test user can register with correct credentials
    // Test user if error is displayed if credentials are not correct
    // Test if registerd user can login
    // Test if unregisterd user cannot be logged in
}
