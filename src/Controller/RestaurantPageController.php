<?php

namespace App\Controller;

use App\Repository\RestaurantRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RestaurantPageController extends AbstractController
{
    #[Route('/restaurants', name: 'app_restaurant_page', methods: ['GET'])]
    public function index(RestaurantRepository $repository): Response
    {
        return $this->render('restaurant_page/index.html.twig', [
            'restaurants' => $repository->findAll(),
        ]);
    }
}