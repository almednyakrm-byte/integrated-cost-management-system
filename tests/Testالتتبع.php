<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\التتبعController;
use App\Repository\التتبعRepository;
use App\Entity\التتبع;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالتتبع extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(التتبعRepository::class);
        $this->controller = new التتبعController($this->repository);
    }

    public function testGetAll()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testGetOne()
    {
        $expectedResponse = ['data' => []];
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getOne($id);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testCreate()
    {
        $expectedResponse = ['data' => []];
        $data = ['name' => 'test'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock('PDOStatement'));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data);

        $response = $this->controller->create($data);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testUpdate()
    {
        $expectedResponse = ['data' => []];
        $id = 1;
        $data = ['name' => 'test'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock('PDOStatement'));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data);

        $response = $this->controller->update($id, $data);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testDelete()
    {
        $expectedResponse = ['data' => []];
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock('PDOStatement'));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id]);

        $response = $this->controller->delete($id);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testGetAllNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn(null);

        $this->controller->getAll();
    }

    public function testGetOneNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $id = 1;
        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->controller->getOne($id);
    }
}


Note: This code assumes that the `التتبعController` class has methods `getAll`, `getOne`, `create`, `update`, `delete` which are being tested. Also, it assumes that the `التتبعRepository` class has methods `findAll` and `find` which are being mocked.