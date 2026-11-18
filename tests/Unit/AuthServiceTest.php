<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Exception\ValidationException;
use App\Service\AuthService;
use PHPUnit\Framework\TestCase;
use Tests\Fake\FakeUserRepository;

/** İzlenebilirlik: UC-01, FR01, FR02, NFR03 */
final class AuthServiceTest extends TestCase
{
    private AuthService $auth;
    private FakeUserRepository $users;

    protected function setUp(): void
    {
        $this->users = new FakeUserRepository();
        $this->auth = new AuthService($this->users);
    }

    public function testPasswordIsStoredHashedNotPlain(): void
    {
        $user = $this->auth->register('Ayşe', 'ayse@example.com', 'gizli-parola', 'buyer');

        $this->assertNotSame('gizli-parola', $user->passwordHash);
        $this->assertTrue(password_verify('gizli-parola', $user->passwordHash));
    }

    public function testInvalidEmailShortPasswordAndAdminRoleAreRejected(): void
    {
        try {
            $this->auth->register('A', 'gecersiz', '123', 'admin');
            $this->fail('ValidationException bekleniyordu');
        } catch (ValidationException $e) {
            $this->assertSame(['name', 'email', 'password', 'role'], array_keys($e->errors));
        }
    }

    public function testDuplicateEmailIsRejectedCaseInsensitively(): void
    {
        $this->auth->register('Ayşe', 'ayse@example.com', 'gizli-parola', 'buyer');
        $this->expectException(ValidationException::class);
        $this->auth->register('Başka', 'AYSE@example.com', 'gizli-parola', 'seller');
    }

    public function testLoginWithWrongPasswordFailsWithGenericMessage(): void
    {
        $this->auth->register('Ayşe', 'ayse@example.com', 'gizli-parola', 'buyer');

        $this->expectException(ValidationException::class);
        $this->auth->login('ayse@example.com', 'yanlis');
    }

    public function testLoginSucceedsWithCorrectCredentials(): void
    {
        $this->auth->register('Ayşe', 'ayse@example.com', 'gizli-parola', 'buyer');
        $this->assertSame('buyer', $this->auth->login('ayse@example.com', 'gizli-parola')->role);
    }
}
