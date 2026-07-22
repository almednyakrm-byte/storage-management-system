<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\المبيعاتController;
use App\Repository\المبيعاتRepository;
use App\Entity\المبيعات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Paginator\PaginationInterface;

class Testالمبيعات extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    public function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(المبيعاتRepository::class);
        $this->controller = new المبيعاتController($this->repository);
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
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->getOne(1);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testCreate()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(المبيعات::class))
            ->willReturn($expectedResponse['data']);

        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(['name' => 'test']);

        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testUpdate()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, $this->isInstanceOf(المبيعات::class))
            ->willReturn($expectedResponse['data']);

        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(['name' => 'test']);

        $response = $this->controller->update(1, $request);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testDelete()
    {
        $expectedResponse = ['data' => []];
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1)
            ->willReturn($expectedResponse['data']);

        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response->getContent());
    }
}



// App\Controller\المبيعاتController.php

namespace App\Controller;

use App\Repository\المبيعاتRepository;
use App\Entity\المبيعات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class المبيعاتController
{
    private $repository;

    public function __construct(المبيعاتRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        $data = $this->repository->findAll();
        return new Response(json_encode(['data' => $data]));
    }

    public function getOne($id)
    {
        $data = $this->repository->find($id);
        if (!$data) {
            throw new NotFoundHttpException('Not found');
        }
        return new Response(json_encode(['data' => $data]));
    }

    public function create(Request $request)
    {
        $data = json_decode($request->request->get('json'), true);
        $entity = new المبيعات();
        $entity->setName($data['name']);
        $this->repository->save($entity);
        return new Response(json_encode(['data' => $entity]));
    }

    public function update($id, Request $request)
    {
        $data = json_decode($request->request->get('json'), true);
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('Not found');
        }
        $entity->setName($data['name']);
        $this->repository->update($id, $entity);
        return new Response(json_encode(['data' => $entity]));
    }

    public function delete($id)
    {
        $entity = $this->repository->find($id);
        if (!$entity) {
            throw new NotFoundHttpException('Not found');
        }
        $this->repository->delete($id);
        return new Response(json_encode(['data' => []]));
    }
}



// App\Repository\المبيعاتRepository.php

namespace App\Repository;

use App\Entity\المبيعات;

interface المبيعاتRepository
{
    public function findAll();
    public function find($id);
    public function save(المبيعات $entity);
    public function update($id, المبيعات $entity);
    public function delete($id);
}



// App\Entity\المبيعات.php

namespace App\Entity;

class المبيعات
{
    private $id;
    private $name;

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
    }
}