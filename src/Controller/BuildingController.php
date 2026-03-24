<?php

namespace App\Controller;

use App\Repository\BuildingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BuildingController extends AbstractController
{
    #[Route('/', name: 'app_building_index')]
    public function index(BuildingRepository $buildingRepository): Response
    {
        $buildings = $buildingRepository->findAll();

        return $this->render('building/index.html.twig', [
            'buildings' => $buildings,
        ]);
    }

    #[Route('/building/{id}', name: 'app_building_show')]
    public function show(int $id, BuildingRepository $buildingRepository): Response
    {
        $building = $buildingRepository->find($id);

        if (!$building) {
            throw $this->createNotFoundException('Building not found');
        }

        return $this->render('building/show.html.twig', [
            'building' => $building,
        ]);
    }
}
