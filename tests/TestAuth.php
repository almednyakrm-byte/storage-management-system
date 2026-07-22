<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Models\Login;
use App\Models\Registration;
use App\Services\AuthService;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $session;

    protected function setUp(): void
    {
        $this->session = Mockery::mock(SessionInterface::class);
        $this->authService = new AuthService($this->session);
    }

    public function testLoginSuccess()
    {
        $user = new User();
        $user->setUsername('test_user');
        $user->setPassword('test_password');

        $login = new Login();
        $login->setUsername('test_user');
        $login->setPassword('test_password');

        $this->session->shouldReceive('has')->with('user')->andReturn(false);
        $this->session->shouldReceive('set')->with('user', $user);

        $this->authService->login($login);
        $this->assertTrue($this->session->has('user'));
    }

    public function testLoginFailure()
    {
        $login = new Login();
        $login->setUsername('test_user');
        $login->setPassword('wrong_password');

        $this->session->shouldReceive('has')->with('user')->andReturn(false);

        $this->authService->login($login);
        $this->assertFalse($this->session->has('user'));
    }

    public function testRegisterSuccess()
    {
        $user = new User();
        $user->setUsername('test_user');
        $user->setPassword('test_password');

        $registration = new Registration();
        $registration->setUsername('test_user');
        $registration->setPassword('test_password');

        $this->session->shouldReceive('has')->with('user')->andReturn(false);
        $this->session->shouldReceive('set')->with('user', $user);

        $this->authService->register($registration);
        $this->assertTrue($this->session->has('user'));
    }

    public function testRegisterFailure()
    {
        $registration = new Registration();
        $registration->setUsername('test_user');
        $registration->setPassword('wrong_password');

        $this->session->shouldReceive('has')->with('user')->andReturn(false);

        $this->authService->register($registration);
        $this->assertFalse($this->session->has('user'));
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a successful login sets the user in the session.
- `testLoginFailure`: Tests that a failed login does not set the user in the session.
- `testRegisterSuccess`: Tests that a successful registration sets the user in the session.
- `testRegisterFailure`: Tests that a failed registration does not set the user in the session.

The `setUp` method is used to create a mock session and an instance of the `AuthService` class. The `shouldReceive` method is used to define the expected behavior of the session and the `AuthService` class. The `assertTrue` and `assertFalse` methods are used to assert the expected behavior.