<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted("ROLE_STUDENT")]
#[Route('/student')]
final class StudentController extends AbstractController
{
    #[Route('/dashboard', name: 'app_student_dashboard')]
    public function index(): Response
    {
        $stages = [
            ['title' => 'Développeur Web Junior', 'company' => 'TechStart',
                'location' => 'Lyon', 'duration' => '3 mois'],

            ['title' => 'Assistant Backend Node.js', 'company' => 'DataForge',
                'location' => 'Paris', 'duration' => '6 mois'],

            ['title' => 'Intégrateur Front-End', 'company' => 'PixelCorp',
                'location' => 'Marseille', 'duration' => '2 mois'],
        ];

        $candidatures = [
            ['stage_title' => 'Développeur Web Junior', 'company' => 'TechStart',
                'status' => 'En attente', 'applied_date' => '2024-01-15'],

            ['stage_title' => 'Assistant Backend Node.js', 'company' => 'DataForge',
                'status' => 'Refusé', 'applied_date' => '2024-02-02'],

            ['stage_title' => 'Intégrateur Front-End', 'company' => 'PixelCorp',
                'status' => 'Entretien planifié', 'applied_date' => '2024-02-10'],
        ];

        return $this->render('student/index.html.twig', [
            'offres' => $stages,
            'candidatures' => $candidatures,
        ]);
    }
}
