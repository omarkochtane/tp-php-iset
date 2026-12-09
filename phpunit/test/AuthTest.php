<?php

namespace Test;

use App\Auth;
use PHPUnit\Framework\TestCase;

class AuthTest extends TestCase
{
    private $auth;

    protected function setUp(): void
    {
        $this->auth = new Auth();
    }

    public function testAuthenticateWithValidCredentials()
    {
        $result = $this->auth->authenticate("votre nom", "MDW21");
        $this->assertTrue($result);
    }

    public function testAuthenticateWithInvalidUsername()
    {
        $result = $this->auth->authenticate("utilisateur", "MDW21");
        $this->assertFalse($result);
    }

    public function testAuthenticateWithInvalidPassword()
    {
        $result = $this->auth->authenticate("votre nom", "password123");
        $this->assertFalse($result);
    }

    public function testAuthenticateWithInvalidCredentials()
    {
        $result = $this->auth->authenticate("utilisateur", "password123");
        $this->assertFalse($result);
    }

    public function testAuthenticateWithEmptyUsername()
    {
        $result = $this->auth->authenticate("", "MDW21");
        $this->assertFalse($result);
    }

    public function testAuthenticateWithEmptyPassword()
    {
        $result = $this->auth->authenticate("votre nom", "");
        $this->assertFalse($result);
    }
}