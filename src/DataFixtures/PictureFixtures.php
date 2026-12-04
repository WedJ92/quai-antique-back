<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Picture;
use App\Entity\Restaurant;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class PictureFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
                for ($i = 1; $i <= 10; $i++) {
            $restaurant = $this->getReference('restaurant' . random_int(1, 3), Restaurant::class);

            $picture = new Picture();
            $picture->setTitle("Photo n°$i");
            $picture->setSlug("photo-$i");
            $picture->setRestaurant($restaurant);
            $picture->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($picture);
        }
        $manager->flush();
    }
        public function getDependencies(): array
    {
        return [RestaurantFixtures::class];
    }
}
