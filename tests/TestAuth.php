<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Auth;

class TestAuth extends TestCase
{
    private $auth;
    private $mockDatabase;

    protected function setUp(): void
    {
        $this->mockDatabase = $this->createMock(\PDO::class);
        $this->auth = new Auth($this->mockDatabase);
    }

    public function testLoginSuccess()
    {
        // Mock database query
        $this->mockDatabase->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Mock database execute
        $statement = $this->createMock(\PDOStatement::class);
        $statement->expects($this->once())
            ->method('execute')
            ->with([':username' => 'test', ':password' => 'test']);

        // Mock database fetch
        $statement->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'username' => 'test', 'password' => 'test']);

        // Mock session
        $_SESSION['user_id'] = 1;

        // Test login
        $result = $this->auth->login('test', 'test');
        $this->assertTrue($result);
        $this->assertEquals(1, $_SESSION['user_id']);
    }

    public function testLoginFailure()
    {
        // Mock database query
        $this->mockDatabase->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username AND password = :password')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Mock database execute
        $statement = $this->createMock(\PDOStatement::class);
        $statement->expects($this->once())
            ->method('execute')
            ->with([':username' => 'test', ':password' => 'test']);

        // Mock database fetch
        $statement->expects($this->once())
            ->method('fetch')
            ->willReturn(false);

        // Test login
        $result = $this->auth->login('test', 'test');
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Mock database query
        $this->mockDatabase->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Mock database execute
        $statement = $this->createMock(\PDOStatement::class);
        $statement->expects($this->once())
            ->method('execute')
            ->with([':username' => 'test', ':password' => 'test']);

        // Test register
        $result = $this->auth->register('test', 'test');
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Mock database query
        $this->mockDatabase->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($this->createMock(\PDOStatement::class));

        // Mock database execute
        $statement = $this->createMock(\PDOStatement::class);
        $statement->expects($this->once())
            ->method('execute')
            ->with([':username' => 'test', ':password' => 'test'])
            ->willThrowException(new \PDOException());

        // Test register
        $result = $this->auth->register('test', 'test');
        $this->assertFalse($result);
    }
}