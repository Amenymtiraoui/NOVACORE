<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CyberEscapeController extends AbstractController
{
    #[Route('/cyber-escape/level1', name: 'app_cyber_escape_level1', methods: ['GET', 'POST'])]
public function level1(Request $request): Response
{
    $session = $request->getSession();

    if ($request->isMethod('POST')) {
        $answer = strtoupper(trim(
            $request->request->get('answer', '')
        ));

        $token = $request->request->get('_token', '');

        if (!$this->isCsrfTokenValid('level1', $token)) {
            $this->addFlash('level1_error', 'Invalid security token.');

        } elseif ($answer === 'SECRET CODE') {
            $session->set('level1_completed', true);
            $this->addFlash('level1_success', 'ok');

        } else {
            $this->addFlash('level1_error', 'Incorrect answer. Try again!');
        }

        return $this->redirectToRoute('app_cyber_escape_level1');
    }

    $success = !empty($session->getFlashBag()->get('level1_success'));
    $error = $session->getFlashBag()->get('level1_error')[0] ?? null;

    return $this->render('cyber_escape/level1.html.twig', [
        'success' => $success,
        'error' => $error,
        'level1_completed' => $session->get('level1_completed', false),
    ]);
}
// HOMEPAGE
#[Route('/cyber-escape', name: 'app_cyber_escape', methods: ['GET'])]
public function index(): Response
{
    return $this->render('cyber_escape/home.html.twig');
}

    // MISSION BRIEFING
    #[Route('/cyber-escape/briefing', name: 'app_cyber_escape_briefing')]
    public function briefing(): Response
    {
        return $this->render('cyber_escape/briefing.html.twig');
    }

    // MISSION BOARD - LES ENIGMES
    #[Route('/cyber-escape/enigmes', name: 'app_cyber_escape_enigmes')]
    public function enigmes(): Response
    {
        return $this->render('cyber_escape/enigmes.html.twig');
    }

    // LEVEL 02 - SQL INJECTION
    #[Route('/cyber-escape/level2', name: 'app_cyber_escape_level2', methods: ['GET', 'POST'])]
    public function level2(Request $request): Response
    {
        $session = $request->getSession();

        if (!$session->get('level1_completed', false)) {
            return $this->redirectToRoute('app_cyber_escape_level1');
        }

        $loginError = null;
        $flagError = null;
        $loginSuccess = $session->get('level2_login_success', false);

        if ($request->isMethod('POST')) {
            $action = $request->request->get('action', 'login');

            // LOGIN
            if ($action === 'login') {
                $token = $request->request->get('_token', '');

                $username = $request->request->get('username', '');
                $password = $request->request->get('password', '');

                if (!$this->isCsrfTokenValid('level2_login', $token)) {
                    $loginError = 'Invalid security token.';
                } else {
                    $combinedInput = $username . ' ' . $password;

                    // Educational SQL Injection simulation
                    $patterns = [
                        "/('|%27)\\s*OR\\s*('?\\d+'?\\s*=\\s*'?\\d+'?|TRUE)/i",
                        "/\\bOR\\s+\\d+\\s*=\\s*\\d+/i",
                        "/\\bOR\\s+TRUE\\b/i"
                    ];

                    $sqliDetected = false;

                    foreach ($patterns as $pattern) {
                        if (preg_match($pattern, $combinedInput) === 1) {
                            $sqliDetected = true;
                            break;
                        }
                    }

                    if ($sqliDetected) {
                        $loginSuccess = true;
                        $session->set('level2_login_success', true);
                    } else {
                        $loginError = 'ACCESS DENIED: Invalid credentials.';
                    }
                }
            }

            // FLAG VALIDATION
            elseif ($action === 'validate_flag') {
                $token = $request->request->get('_token', '');

                $flag = trim(
                    $request->request->get('flag', '')
                );

                if (!$this->isCsrfTokenValid('level2_flag', $token)) {
                    $flagError = 'Invalid security token.';
                } elseif (!$loginSuccess) {
                    $flagError = 'Complete the login challenge first.';
                } elseif (hash_equals('CYBER{SQLI_ACCESS_GRANTED}', $flag)) {
                    $session->set('level2_completed', true);
                } else {
                    $flagError = 'Incorrect flag. Try again!';
                }
            }
        }

        return $this->render('cyber_escape/level2.html.twig', [
            'login_error' => $loginError,
            'login_success' => $loginSuccess,
            'flag_error' => $flagError,
            'level2_completed' => $session->get('level2_completed', false),
        ]);
    }
// RESET ALL CHALLENGE PROGRESS
#[Route('/cyber-escape/reset-progress', name: 'app_cyber_escape_reset_progress', methods: ['POST'])]
public function resetProgress(Request $request): Response
{
    if (!$this->isCsrfTokenValid(
        'reset_progress',
        $request->request->get('_token', '')
    )) {
        return new Response('Invalid CSRF token', Response::HTTP_FORBIDDEN);
    }

    $session = $request->getSession();

    $session->remove('level1_completed');
    $session->remove('level2_login_success');
    $session->remove('level2_completed');
    $session->remove('forensics_stage');

    $session->getFlashBag()->clear();

    return new Response('', Response::HTTP_NO_CONTENT);
}

}

