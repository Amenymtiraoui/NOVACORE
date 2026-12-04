<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

/**
 * Connexion et déconnexion de l'administration du musée.
 *
 * Le traitement de l'authentification et de la déconnexion est assuré par
 * le pare-feu Symfony (`config/packages/security.yaml`). Ce contrôleur se
 * contente d'afficher le formulaire et de renvoyer vers l'accueil.
 */
class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // Déjà connecté : inutile d'afficher le formulaire.
        if (null !== $this->getUser()) {
            return $this->redirectToRoute('app_home');
        }

        return $this->render('security/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error' => $authenticationUtils->getLastAuthenticationError(),
        ]);
    }

    #[Route('/deconnexion', name: 'app_logout', methods: ['GET', 'POST'])]
    public function logout(): Response
    {
        // Cette route est interceptée par le pare-feu (voir security.yaml).
        // Si l'on arrive ici, c'est que personne n'était connecté.
        return $this->redirectToRoute('app_home');
    }
}
