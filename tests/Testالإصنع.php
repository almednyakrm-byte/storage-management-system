<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\ManufactureController;
use App\Repository\ManufactureRepository;
use App\Entity\Manufacture;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestManufacture extends TestCase
{
    private $controller;
    private $repository;
    private $manufacture;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(ManufactureRepository::class);
        $this->controller = new ManufactureController($this->repository);
        $this->manufacture = new Manufacture();
    }

    public function testGetManufactures()
    {
        $manufactures = [new Manufacture(), new Manufacture()];
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($manufactures);

        $response = $this->controller->getManufactures();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($manufactures), $response->getContent());
    }

    public function testGetManufactureById()
    {
        $manufacture = new Manufacture();
        $manufacture->setId(1);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($manufacture);

        $response = $this->controller->getManufacture(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($manufacture), $response->getContent());
    }

    public function testGetManufactureByIdNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getManufacture(1);
    }

    public function testCreateManufacture()
    {
        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->manufacture);

        $request = new Request();
        $request->request->set('name', 'Manufacture Name');
        $response = $this->controller->createManufacture($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateManufacture()
    {
        $manufacture = new Manufacture();
        $manufacture->setId(1);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($manufacture);
        $this->repository->expects($this->once())
            ->method('save')
            ->with($manufacture);

        $request = new Request();
        $request->request->set('name', 'Manufacture Name');
        $response = $this->controller->updateManufacture(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testUpdateManufactureNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Manufacture Name');
        $this->controller->updateManufacture(1, $request);
    }

    public function testDeleteManufacture()
    {
        $manufacture = new Manufacture();
        $manufacture->setId(1);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($manufacture);
        $this->repository->expects($this->once())
            ->method('remove')
            ->with($manufacture);

        $response = $this->controller->deleteManufacture(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteManufactureNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->deleteManufacture(1);
    }
}


This test file covers the following scenarios:

- `testGetManufactures`: Tests the GET request to retrieve all manufactures.
- `testGetManufactureById`: Tests the GET request to retrieve a manufacture by ID.
- `testGetManufactureByIdNotFound`: Tests the GET request to retrieve a manufacture by ID when it does not exist.
- `testCreateManufacture`: Tests the POST request to create a new manufacture.
- `testUpdateManufacture`: Tests the PUT request to update an existing manufacture.
- `testUpdateManufactureNotFound`: Tests the PUT request to update a manufacture that does not exist.
- `testDeleteManufacture`: Tests the DELETE request to delete a manufacture.
- `testDeleteManufactureNotFound`: Tests the DELETE request to delete a manufacture that does not exist.

Each test method uses the `createMock` method to create a mock object for the `ManufactureRepository` class, and then sets up the expected behavior for the mock object using the `expects` method. The test then calls the corresponding method on the `ManufactureController` class and asserts that the response is as expected.