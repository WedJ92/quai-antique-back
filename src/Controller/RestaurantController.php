<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RestaurantRepository;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api/restaurant', name: 'app_api_restaurant_')]
final class RestaurantController extends AbstractController
{
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id, RestaurantRepository $repository): JsonResponse
    {
        $restaurant = $repository->find($id);

        if (!$restaurant) {
            return $this->json(['error' => 'Restaurant introuvable'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($restaurant, Response::HTTP_OK, [], ['groups' => 'restaurant:read']);
    }

    #[Route('', name: 'index', methods: ['GET'])]
    public function index(RestaurantRepository $repository): JsonResponse
    {
        $restaurants = $repository->findAll();

        return $this->json($restaurants, Response::HTTP_OK, [], ['groups' => 'restaurant:read']);
    }
}
