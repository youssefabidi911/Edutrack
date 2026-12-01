<?php

namespace App\Controller;

use App\Repository\EtudiantRepository;
use App\Repository\NoteRepository;
use App\Repository\AbsenceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/etudiant')]
class EspaceEtudiantController extends AbstractController
{
    private function getEtudiantConnecte(
        EtudiantRepository $etudiantRepository
    ) {
        $this->denyAccessUnlessGranted('ROLE_ETUDIANT');

        $etudiant = $etudiantRepository->findOneBy([
            'user' => $this->getUser()
        ]);

        if (!$etudiant) {
            throw $this->createNotFoundException(
                'Aucun profil étudiant associé à ce compte.'
            );
        }

        return $etudiant;
    }

    #[Route('/mes-notes', name: 'etudiant_mes_notes')]
    public function mesNotes(
        EtudiantRepository $etudiantRepository,
        NoteRepository $noteRepository
    ): Response {
        $etudiant = $this->getEtudiantConnecte($etudiantRepository);

        $notes = $noteRepository->findBy(
            ['etudiant' => $etudiant],
            ['dateEvalu' => 'DESC']
        );

        return $this->render('espace_etudiant/notes.html.twig', [
            'etudiant' => $etudiant,
            'notes' => $notes,
        ]);
    }

    #[Route('/mes-absences', name: 'etudiant_mes_absences')]
    public function mesAbsences(
        EtudiantRepository $etudiantRepository,
        AbsenceRepository $absenceRepository
    ): Response {
        $etudiant = $this->getEtudiantConnecte($etudiantRepository);

        $absences = $absenceRepository->findBy(
            ['etudiant' => $etudiant],
            ['dateAbs' => 'DESC']
        );

        return $this->render('espace_etudiant/absences.html.twig', [
            'etudiant' => $etudiant,
            'absences' => $absences,
        ]);
    }
}
