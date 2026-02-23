<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use App\Entity\Product;
use App\Entity\User;

use Faker\Factory;

use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{

    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {

        // Inicialitzem Faker per generar dades falses
        $faker = Factory::create();

        // Creem un array buit per guardar els usuaris que anem creant
        $users = [];

        // Bucle per crear 5 usuaris
        for ($i = 0; $i < 5; $i++) {
            $user = new User();
            $user->setEmail($faker->unique()->safeEmail());
            $user->setName($faker->name());
            
            // Encriptem una contrasenya senzilla ('123456') per a tots els usuaris de prova
            $password = $this->hasher->hashPassword($user, '123456');
            $user->setPassword($password);

            // Preparem l'usuari per ser guardat
            $manager->persist($user);
            
            // Afegim l'usuari a l'array per poder assignar-li productes després
            $users[] = $user;
        }
    
        // Bucle per crear 20 productes
        for ($i = 0; $i < 20; $i++) {
            $product = new Product();
            // Generem un títol de 3 paraules i una descripció de 2 paràgrafs
            $product->setTitle($faker->words(3, true));
            $product->setDescription($faker->paragraphs(2, true));
            
            // Preu aleatori entre 5 i 500 amb 2 decimals
            $product->setPrice($faker->randomFloat(2, 5, 500));
            
            // Generem una imatge aleatòria amb l'API de Picsum
            $product->setImage('https://picsum.photos/seed/producte' . $i . '/400/300');
            
            // Data de creació aleatòria dels últims 6 mesos
            $product->setCreatedAt($faker->dateTimeBetween('-6 months', 'now'));

            // Escollim un usuari aleatori de l'array que hem creat abans
            $randomUser = $users[array_rand($users)];
            $product->setOwner($randomUser);

            // Preparem el producte per ser guardat
            $manager->persist($product);
        }

        // Executem la sentència SQL per guardar-ho tot a la base de dades
        $manager->flush();
    }
}
