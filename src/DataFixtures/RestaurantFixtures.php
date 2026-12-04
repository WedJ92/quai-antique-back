<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Restaurant;

class RestaurantFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $restaurant = new Restaurant();
            $restaurant->setName("Quai Antique n°$i");
            $restaurant->setDescription("Description du restaurant n°$i");
            $restaurant->setAmOpeningTime(['12:00', '14:00']);
            $restaurant->setPmOpeningTime(['19:00', '22:00']);
            $restaurant->setMaxGuest(random_int(10, 50));
            $restaurant->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($restaurant);
            $this->addReference("restaurant$i", $restaurant);
        }

        $manager->flush();
    }
}
