<?php

namespace App\Controller;

use App\Entity\Car;
use App\Repository\CarRepository;
use App\Dto\CarDto;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class CarController extends AbstractController
{

    #[Route('/car')]
    public function index(EntityManagerInterface $entityManager): JsonResponse
    {
        $cars = $entityManager->getRepository(Car::class)->findAll();

        $data = [];
        foreach($cars as $car){
            $data[] = [
                'id' => $car->getId(),
                'brand' => $car->getBrand(),
                'model' => $car->getModel(),
                'year' => $car->getYear(),
                'kilometers' => $car->getKilometers()
            ];
        }

        return $this->json($data);
    }

    #[Route('/car/add', name: "create_car", methods: ['POST'], format: 'json')]
    public function createCar(
        #[MapRequestPayload] CarDto $carDto,
        EntityManagerInterface $entityManager
    ): JsonResponse{
        $car = new Car();
        $car = $this->setFromDto($car, $carDto);

        $entityManager->persist($car);

        $entityManager->flush();

        return $this->json(['id' => $car->getId()]);
    }

    #[Route('/car/{id}', name: 'read_car', methods: ['GET'], format: 'json')]
    public function show(Car $car): JsonResponse{
        return $this->json([
            'id' => $car->getId(),
            'brand' => $car->getBrand(),
            'model' => $car->getModel(),
            'year' => $car->getYear(),
            'kilometers' => $car->getKilometers()
        ]);
    }

    #[Route('/car/edit/{id}', name: 'update_car', methods: ['PATCH'], format: 'json')]
    public function update(
        #[MapRequestPayload] CarDto $carDto,
        EntityManagerInterface $entityManager,
        int $id
        ): JsonResponse{

        $car = $entityManager->getRepository(Car::class)->find($id);

        if(!$car){
            throw $this->createNotFoundException("Car not found for id " . $id);
        }

        $car = $this->setFromDto($car, $carDto);

        $entityManager->persist($car);
        $entityManager->flush();

        return $this->json(['id' => $car->getId()]);
    }

    #[Route('/car/delete/{id}', name: "delete_car", methods: ['DELETE'])]
    public function delete(EntityManagerInterface $entityManager, int $id): Response{
        $car = $entityManager->getRepository(Car::class)->find($id);    
        if(!$car){
            throw $this->createNotFoundException("Car not found for id " . $id);
        }

        $id = $car->getId();

        $entityManager->remove($car);
        $entityManager->flush();

        return new Response('Voiture supprimée ; id ' . $id);
    }

    private function setFromDto(Car $car, CarDto $carDto): Car{
        $car->setBrand($carDto->brand);
        $car->setModel($carDto->model);
        $car->setYear($carDto->year);
        $car->setKilometers($carDto->kilometers);

        return $car;
    }
}