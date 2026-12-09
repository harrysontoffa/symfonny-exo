<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Category;
use App\Entity\ProfilIcon;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private const PLAIN_PASSWORD = 'password';

    public function __construct(
        private readonly UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        //Création d'un objet Faker
        $faker = Faker\Factory::create('fr_FR');

        //Créer les ProfilIcon (images présentes dans public/uploads/images)
        $profilIcons = [];
        foreach (['profil.png', 'profil-6b16c46c7935c.png', 'profil3-6b191f454f87e.png'] as $index => $file) {
            $profilIcon = (new ProfilIcon())
                ->setUrl($file)
                ->setName('Icone ' . ($index + 1))
                ->setAlt('Icone de profil ' . ($index + 1));
            $manager->persist($profilIcon);
            $profilIcons[] = $profilIcon;
        }

        //Créer les Users (1 admin + 19 users) avec un ProfilIcon existant
        $users = [];
        for ($i = 0; $i < 20; $i++) {
            $user = (new User())
                ->setEmail($i === 0 ? 'admin@example.com' : $faker->unique()->safeEmail())
                ->setRoles($i === 0 ? ['ROLE_ADMIN'] : [])
                ->setFirstname($faker->firstName())
                ->setLastname($faker->lastName())
                ->setProfilIcon($faker->randomElement($profilIcons));
            $user->setPassword($this->hasher->hashPassword($user, self::PLAIN_PASSWORD));
            $manager->persist($user);
            $users[] = $user;
        }

        $categories = [];
        //Créer les 20 categories
        for ($i = 0; $i < 20; $i++) {
            //Créer des objets
            $category = (new Category())
                ->setName($faker->word());
            //persister l'objet
            $manager->persist($category);
            $categories[] = $category;
        }

        //Créer les 60 Book
        for ($i = 0; $i < 60; $i++) {
            $book = (new Book())
                ->setTitle($faker->sentence(3))
                ->setResume($faker->paragraph(2))
                ->setPublishAt(new \DateTimeImmutable($faker->date('Y-m-d')))
                ->setAuthor($faker->firstName() . " " . $faker->lastName());
            //5 catégories distinctes par livre
            foreach ($faker->randomElements($categories, 5) as $category) {
                $book->addCategory($category);
            }
            //entre 0 et 5 users distincts par livre (table book_user)
            foreach ($faker->randomElements($users, $faker->numberBetween(0, 5)) as $user) {
                $book->addUser($user);
            }

            $manager->persist($book);
        }
        //envoyer et exécuter la requête insert
        $manager->flush();
    }
}
