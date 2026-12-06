<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\RestaurantRepository;
use Symfony\Component\HttpFoundation\Response;
use App\Entity\Restaurant;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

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

    #[Route('', name: 'new', methods: ['POST'])]
    public function new(Request $request, SerializerInterface $serializer, EntityManagerInterface $manager): JsonResponse
    {
        $restaurant = $serializer->deserialize($request->getContent(), Restaurant::class, 'json');
        $restaurant->setCreatedAt(new \DateTimeImmutable());

        $manager->persist($restaurant);
        $manager->flush();

        return $this->json($restaurant, Response::HTTP_CREATED, [], ['groups' => 'restaurant:read']);
    }

    #[Route('/{id}', name: 'edit', methods: ['PUT'])]
    public function edit(int $id, Request $request, RestaurantRepository $repository, SerializerInterface $serializer, EntityManagerInterface $manager): JsonResponse
    {
        $restaurant = $repository->find($id);

        if (!$restaurant) {
            return $this->json(['error' => 'Restaurant introuvable'], Response::HTTP_NOT_FOUND);
        }

        $serializer->deserialize(
            $request->getContent(),
            Restaurant::class,
            'json',
            [AbstractNormalizer::OBJECT_TO_POPULATE => $restaurant]
        );
        $restaurant->setUpdatedAt(new \DateTimeImmutable());

        $manager->flush();

        return $this->json($restaurant, Response::HTTP_OK, [], ['groups' => 'restaurant:read']);
    }


    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id, RestaurantRepository $repository, EntityManagerInterface $manager): JsonResponse
    {
        $restaurant = $repository->find($id);

        if (!$restaurant) {
            return $this->json(['error' => 'Restaurant introuvable'], Response::HTTP_NOT_FOUND);
        }

        $manager->remove($restaurant);
        $manager->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
