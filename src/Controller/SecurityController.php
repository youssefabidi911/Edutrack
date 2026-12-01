<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    /**
     * Role selection page
     */
    #[Route('/choose-role', name: 'app_role_selection')]
    public function chooseRole(): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('security/choose_role.html.twig');
    }

    /**
     * Login page
     */
    #[Route('/login', name: 'app_login')]
    public function login(
        Request $request,
        AuthenticationUtils $authenticationUtils
    ): Response {

        // Redirect already authenticated users
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        // Available roles
        $roles = [
            'admin' => [
                'label' => 'Administrateur',
                'role' => 'ROLE_ADMIN',
            ],
            'enseignant' => [
                'label' => 'Enseignant',
                'role' => 'ROLE_ENSEIGNANT',
            ],
            'etudiant' => [
                'label' => 'Étudiant',
                'role' => 'ROLE_ETUDIANT',
            ],
        ];

        // Get selected role
        $selectedRole = $request->query->get(
            'role',
            $request->request->get('selected_role', 'etudiant')
        );

        // Validate selected role
        if (!isset($roles[$selectedRole])) {
            return $this->redirectToRoute('app_role_selection');
        }

        // Authentication error
        $error = $authenticationUtils->getLastAuthenticationError();

        // Last entered email
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
            'selected_role' => $selectedRole,
            'role_label' => $roles[$selectedRole]['label'],
        ]);
    }

    /**
     * Logout
     */
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException(
            'This method is intercepted by the logout key on your firewall.'
        );
    }
}
