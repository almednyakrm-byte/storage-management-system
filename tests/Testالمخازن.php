<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\المخازنController;
use App\Repository\المخازنRepository;
use App\Entity\المخازن;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class Testالمخازن extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(المخازنRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new المخازنController($this->repository, $this->entityManager);
    }

    public function testGetAll(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetById(): void
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new المخازن());
        $response = $this->controller->getById(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate(): void
    {
        $expectedResponse = new JsonResponse(['message' => 'المخازن created successfully']);
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new المخازن());
        $request = new Request([], [], ['المخازن' => new المخازن()]);
        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate(): void
    {
        $expectedResponse = new JsonResponse(['message' => 'المخازن updated successfully']);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new المخازن());
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new المخازن());
        $request = new Request([], [], ['المخازن' => new المخازن()]);
        $response = $this->controller->update(1, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete(): void
    {
        $expectedResponse = new JsonResponse(['message' => 'المخازن deleted successfully']);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new المخازن());
        $this->repository->expects($this->once())
            ->method('remove')
            ->with(new المخازن());
        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetByIdNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);
        $this->controller->getById(1);
    }

    public function testCreateInvalidRequest(): void
    {
        $this->expectException(EntityNotFoundException::class);
        $request = new Request([], [], []);
        $this->controller->create($request);
    }
}