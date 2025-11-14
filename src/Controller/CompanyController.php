<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted("ROLE_COMPANY")]
#[Route('/company')]
final class CompanyController extends AbstractController
{
    #[Route('/dashboard', name: 'app_company_dashboard')]
    public function index(): Response
    {
        $offres = [
            ['title' => 'Développeur Web Junior', 'published_date' => '2024-01-05',
                'candidates_count' => 12, 'status' => 'active'],

            ['title' => 'UI/UX Designer Stagiaire', 'published_date' => '2024-01-20',
                'candidates_count' => 7, 'status' => 'active'],

            ['title' => 'Assistant Backend PHP', 'published_date' => '2024-02-02',
                'candidates_count' => 4, 'status' => 'archived'],
        ];

        $candidatures = [
            ['student_name' => 'Marie Dupont', 'stage_title' => 'Développeur Web Junior',
                'applied_date' => '2024-01-15', 'status' => 'new'],

            ['student_name' => 'Lucas Bernard', 'stage_title' => 'UI/UX Designer Stagiaire',
                'applied_date' => '2024-01-28', 'status' => 'reviewed'],

            ['student_name' => 'Sarah Martin', 'stage_title' => 'Développeur Web Junior',
                'applied_date' => '2024-01-30', 'status' => 'interview_scheduled'],

            ['student_name' => 'Jules Caron', 'stage_title' => 'Assistant Backend PHP',
                'applied_date' => '2024-02-10', 'status' => 'rejected'],
        ];

        return $this->render('company/index.html.twig', [
            'offres' => $offres,
            'candidatures' => $candidatures,
        ]);
    }
}
