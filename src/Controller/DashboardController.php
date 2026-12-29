<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(): Response
    {
        return $this->render('dashboard/index.html.twig', [
            'stats' => [
                ['label' => 'Contacts', 'value' => 320],
                ['label' => 'Deals', 'value' => 28],
                ['label' => 'Revenue', 'value' => 'EUR 45,200'],
            ],
        ]);
    }
}
