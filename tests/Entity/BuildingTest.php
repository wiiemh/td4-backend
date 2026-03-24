<?php

namespace App\Tests\Entity;

use App\Entity\Building;
use App\Entity\Person;
use PHPUnit\Framework\TestCase;

class BuildingTest extends TestCase
{
    public function testBuildingCreation(): void
    {
        $building = new Building();
        $building->setName('Test Building');
        $building->setAddress('123 Main St');
        $building->setFloors(5);

        $this->assertEquals('Test Building', $building->getName());
        $this->assertEquals('123 Main St', $building->getAddress());
        $this->assertEquals(5, $building->getFloors());
    }

    public function testBuildingPeople(): void
    {
        $building = new Building();
        $person = new Person();
        $person->setFirstName('John');
        $person->setLastName('Doe');
        $person->setEmail('john@example.com');

        $building->addPerson($person);

        $this->assertCount(1, $building->getPeople());
        $this->assertEquals($building, $person->getBuilding());
    }
}
