<?php

namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

class CarApiController extends AbstractController
{
    #[Route('/api/cars', name: 'api_cars', methods: ['GET'])]
    public function index()
    {
        $cars = [
            ['id' => 1, 'make' => 'Toyota', 'model' => 'Camry'],
            ['id' => 2, 'make' => 'Honda', 'model' => 'Civic'],
            ['id' => 3, 'make' => 'Ford', 'model' => 'Mustang'],
        ];

        return $this->json($cars);
    }

    #[Route('/api/cars/{id}', name: 'api_car_detail', methods: ['GET'])]
    public function getCarById($id)
    {
        $car = ['id' => $id, 'make' => 'Toyota', 'model' => 'Camry'];
        return $this->json($car);
    }

    #[Route('/api/cars', name: 'api_create_car', methods: ['POST'])]
    public function createCar()
        {
            $newCar = ['id' => 4, 'make' => 'Tesla', 'model' => 'Model 3'];
            return $this->json($newCar, 201);
        }
}