<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CostController;
use App\Repository\CostRepository;
use App\Service\CostService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Testالتكاليف extends TestCase
{
    private $costController;
    private $costRepository;
    private $costService;
    private $pdo;

    protected function setUp(): void
    {
        $this->costRepository = $this->createMock(CostRepository::class);
        $this->costService = $this->createMock(CostService::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->costController = new CostController($this->costRepository, $this->costService, $this->pdo);
    }

    public function testGetAllCosts()
    {
        $this->costRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Cost 1'],
                ['id' => 2, 'name' => 'Cost 2'],
            ]);

        $response = $this->costController->getAllCosts();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetCostById()
    {
        $this->costRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Cost 1']);

        $response = $this->costController->getCostById(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetCostByIdNotFound()
    {
        $this->costRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->costController->getCostById(1);
    }

    public function testCreateCost()
    {
        $request = new Request([], [], ['name' => 'Cost 1']);
        $this->costService->expects($this->once())
            ->method('create')
            ->with(['name' => 'Cost 1'])
            ->willReturn(['id' => 1, 'name' => 'Cost 1']);

        $response = $this->costController->createCost($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateCost()
    {
        $request = new Request([], [], ['name' => 'Cost 1']);
        $this->costRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Cost 1']);
        $this->costService->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Cost 1'])
            ->willReturn(['id' => 1, 'name' => 'Cost 1']);

        $response = $this->costController->updateCost(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateCostNotFound()
    {
        $request = new Request([], [], ['name' => 'Cost 1']);
        $this->costRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->costController->updateCost(1, $request);
    }

    public function testDeleteCost()
    {
        $this->costRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Cost 1']);
        $this->costService->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->costController->deleteCost(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteCostNotFound()
    {
        $this->costRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->costController->deleteCost(1);
    }
}


This test file covers the following scenarios:

- `testGetAllCosts`: Tests the `getAllCosts` method to ensure it returns a successful response with a list of costs.
- `testGetCostById`: Tests the `getCostById` method to ensure it returns a successful response with a cost object.
- `testGetCostByIdNotFound`: Tests the `getCostById` method to ensure it throws a `NotFoundHttpException` when the cost is not found.
- `testCreateCost`: Tests the `createCost` method to ensure it creates a new cost and returns a successful response.
- `testUpdateCost`: Tests the `updateCost` method to ensure it updates an existing cost and returns a successful response.
- `testUpdateCostNotFound`: Tests the `updateCost` method to ensure it throws a `NotFoundHttpException` when the cost is not found.
- `testDeleteCost`: Tests the `deleteCost` method to ensure it deletes a cost and returns a successful response.
- `testDeleteCostNotFound`: Tests the `deleteCost` method to ensure it throws a `NotFoundHttpException` when the cost is not found.

Note that this test file assumes that the `CostController` class has the following methods:

- `getAllCosts`
- `getCostById`
- `createCost`
- `updateCost`
- `deleteCost`

Also, it assumes that the `CostRepository` class has the following methods:

- `findAll`
- `find`

And the `CostService` class has the following methods:

- `create`
- `update`
- `delete`