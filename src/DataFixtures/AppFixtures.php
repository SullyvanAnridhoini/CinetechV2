<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Movie;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        $categories = [];
        foreach (['Science-Fiction', 'Action', 'Thriller', 'Comédie', 'Drame'] as $name) {
            $category = (new Category())->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        for ($i = 0; $i < 30; ++$i) {
            $movie = (new Movie())
                ->setTitle(ucfirst($faker->words(3, true)))
                ->setSynopsis($faker->realText(250))
                ->setDuration($faker->numberBetween(80, 180))
                ->setReleaseDate(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-30 years')))
                ->setRating($faker->randomFloat(1, 1, 5))
                ->setCategory($faker->randomElement($categories));
            $manager->persist($movie);
        }

        foreach ([['admin@cinetech.fr', 'admin123', ['ROLE_ADMIN']], ['user@cinetech.fr', 'user1234', []]] as [$email, $password, $roles]) {
            $user = (new User())->setEmail($email)->setRoles($roles);
            $user->setPassword($this->hasher->hashPassword($user, $password));
            $manager->persist($user);
        }

        $manager->flush();
    }
}
