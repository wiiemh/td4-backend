<?php

namespace App\Tests\Entity;

use App\Entity\Person;
use App\Entity\Building;
use PHPUnit\Framework\TestCase;

class PersonTest extends TestCase
{
    public function testPersonCreation(): void
    {
        $person = new Person();
        $person->setFirstName('Jane');
        $person->setLastName('Smith');
        $person->setEmail('jane@example.com');

        $this->assertEquals('Jane', $person->getFirstName());
        $this->assertEquals('Smith', $person->getLastName());
        $this->assertEquals('jane@example.com', $person->getEmail());
    }

    public function testPersonBuilding(): void
    {
        $building = new Building();
        $building->setName('Office');
        $building->setAddress('456 Oak Ave');
        $building->setFloors(3);

        $person = new Person();
        $person->setFirstName('Bob');
        $person->setLastName('Johnson');
        $person->setEmail('bob@example.com');
        $person->setBuilding($building);

        $this->assertEquals($building, $person->getBuilding());
    }
}
