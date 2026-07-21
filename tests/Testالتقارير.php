<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ReportsController;
use App\Repository\ReportsRepository;
use App\Entity\Report;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;

class Testالتقارير extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(ReportsRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);

        $this->controller = new ReportsController($this->repository, $this->entityManager, $this->router);
    }

    public function testGetReports()
    {
        $request = new Request();
        $request->attributes->set('page', 1);
        $request->attributes->set('limit', 10);

        $this->repository->expects($this->once())
            ->method('getReports')
            ->with(1, 10)
            ->willReturn([
                new Report(),
                new Report(),
                new Report(),
            ]);

        $response = $this->controller->getReports($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateReport()
    {
        $request = new Request();
        $request->request->set('title', 'Test Report');
        $request->request->set('description', 'This is a test report');

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->repository->expects($this->once())
                ->method('createReport')
                ->with('Test Report', 'This is a test report')
            );

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->createReport($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateReport()
    {
        $request = new Request();
        $request->attributes->set('id', 1);
        $request->request->set('title', 'Updated Report');
        $request->request->set('description', 'This is an updated report');

        $report = new Report();
        $report->setId(1);
        $report->setTitle('Test Report');
        $report->setDescription('This is a test report');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($report);

        $this->entityManager->expects($this->once())
            ->method('merge')
            ->with($report);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->updateReport($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteReport()
    {
        $request = new Request();
        $request->attributes->set('id', 1);

        $report = new Report();
        $report->setId(1);
        $report->setTitle('Test Report');
        $report->setDescription('This is a test report');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($report);

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($report);

        $this->entityManager->expects($this->once())
            ->method('flush');

        $response = $this->controller->deleteReport($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}