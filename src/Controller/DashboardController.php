<?php

namespace App\Controller;

use App\Repository\EtudiantRepository;
use App\Repository\EnseignantRepository;
use App\Repository\FormationRepository;
use App\Repository\DepartementRepository;
use App\Repository\MatiereRepository;
use App\Repository\InscriptionRepository;
use App\Repository\NoteRepository;
use App\Repository\AbsenceRepository;
use App\Repository\SeanceRepository;
use App\Repository\SalleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('admin_dashboard');
        }

        if ($this->isGranted('ROLE_ENSEIGNANT')) {
            return $this->redirectToRoute('enseignant_dashboard');
        }

        if ($this->isGranted('ROLE_ETUDIANT')) {
            return $this->redirectToRoute('etudiant_dashboard');
        }

        throw $this->createAccessDeniedException();
    }

    #[Route('/admin/dashboard', name: 'admin_dashboard')]
    public function adminDashboard(
        EtudiantRepository $etudiantRepository,
        EnseignantRepository $enseignantRepository,
        FormationRepository $formationRepository,
        DepartementRepository $departementRepository,
        MatiereRepository $matiereRepository,
        InscriptionRepository $inscriptionRepository,
        NoteRepository $noteRepository,
        AbsenceRepository $absenceRepository,
        SeanceRepository $seanceRepository,
        SalleRepository $salleRepository
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $stats = [
            'etudiants' => $etudiantRepository->count([]),
            'enseignants' => $enseignantRepository->count([]),
            'formations' => $formationRepository->count([]),
            'departements' => $departementRepository->count([]),
            'matieres' => $matiereRepository->count([]),
            'inscriptions' => $inscriptionRepository->count([]),
            'notes' => $noteRepository->count([]),
            'absences' => $absenceRepository->count([]),
            'seances' => $seanceRepository->count([]),
            'salles' => $salleRepository->count([]),
        ];

        return $this->render('dashboard/admin.html.twig', [
            'stats' => $stats,
        ]);
    }

    #[Route('/enseignant/dashboard', name: 'enseignant_dashboard')]
    public function enseignantDashboard(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ENSEIGNANT');

        return $this->render('dashboard/enseignant.html.twig');
    }

    #[Route('/etudiant/dashboard', name: 'etudiant_dashboard')]
    public function etudiantDashboard(): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ETUDIANT');

        return $this->render('dashboard/etudiant.html.twig');
    }
}
