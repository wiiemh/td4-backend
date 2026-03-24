<?php

namespace App\Command;

use App\Entity\Building;
use App\Entity\Person;
use Doctrine\ORM\EntityManagerInterface;
use Faker\Factory;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:seed', description: 'Ajoute des données de test en base de données')]
class SeedCommand extends Command
{
    public function __construct(private EntityManagerInterface $em)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $faker = Factory::create('fr_FR');

        // Créer 5 bâtiments
        for ($i = 0; $i < 5; $i++) {
            $building = new Building();
            $building->setName($faker->company)
                ->setAddress($faker->address)
                ->setFloors($faker->numberBetween(1, 20));

            $this->em->persist($building);
            $this->em->flush();

            // Ajouter 3-8 personnes par bâtiment
            for ($j = 0; $j < $faker->numberBetween(3, 8); $j++) {
                $person = new Person();
                $person->setFirstName($faker->firstName)
                    ->setLastName($faker->lastName)
                    ->setEmail($faker->email)
                    ->setBuilding($building);

                $this->em->persist($person);
            }
        }

        $this->em->flush();
        $output->writeln('<info>✅ Données de test ajoutées avec succès!</info>');

        return Command::SUCCESS;
    }
}
