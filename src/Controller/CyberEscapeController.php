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
    public function enigmes(Request $request): Response
{
    $session = $request->getSession();

    $completed = [
        'level1' => $session->get('level1_completed', false),
        'level2' => $session->get('level2_completed', false),
        'level3' => $session->get('level3_completed', false),
        'level4' => $session->get('level4_completed', false),
        'level5' => $session->get('level5_completed', false),
        'forensics' => $session->get('forensics_stage', 1) >= 4,
    ];

    $completedCount = count(array_filter($completed));

    return $this->render('cyber_escape/enigmes.html.twig', [
        'completed' => $completed,
        'completedCount' => $completedCount,
    ]);
}

    // LEVEL 02 - SQL INJECTION
    #[Route('/cyber-escape/level2', name: 'app_cyber_escape_level2', methods: ['GET', 'POST'])]
    public function level2(Request $request): Response
    {
        $session = $request->getSession();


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

    // LEVEL 03 - REVERSE ENGINEERING
    #[Route('/cyber-escape/level3', name: 'app_cyber_escape_level3', methods: ['GET', 'POST'])]
    public function level3(Request $request): Response
    {
        $session = $request->getSession();
        $error = null;

        if ($request->isMethod('POST')) {
            $token = $request->request->get('_token', '');
            $answer = strtoupper(trim($request->request->get('answer', '')));

            if (!$this->isCsrfTokenValid('level3', $token)) {
                $error = 'Invalid security token.';
            } elseif (hash_equals('MUSEUM42', $answer)) {
                $session->set('level3_completed', true);
                $this->addFlash('level3_success', 'Level 03 completed.');
                return $this->redirectToRoute('app_cyber_escape_level3');
            } else {
                $error = 'Incorrect password. Analyze the algorithm again.';
            }
        }

        $success = $session->get('level3_completed', false);
        $flashError = $session->getFlashBag()->get('level3_error');
        if ($error === null && !empty($flashError)) {
            $error = $flashError[0];
        }

        return $this->render('cyber_escape/level3.html.twig', [
            'success' => $success,
            'error' => $error,
        ]);
    }

    // LEVEL 04 - PWN / BUFFER OVERFLOW
    #[Route('/cyber-escape/level4', name: 'app_cyber_escape_level4', methods: ['GET', 'POST'])]
    public function level4(Request $request): Response
    {
        $session = $request->getSession();

        if (!$session->get('level3_completed', false)) {
            return $this->redirectToRoute('app_cyber_escape_level3');
        }

        $error = null;

        if ($request->isMethod('POST')) {
            $token = $request->request->get('_token', '');
            $payload = $request->request->get('payload', '');

            if (!$this->isCsrfTokenValid('level4', $token)) {
                $error = 'Invalid security token.';
            } elseif (strlen($payload) > 16 && substr($payload, 16) === 'ADMIN') {
                $session->set('level4_completed', true);
                return $this->redirectToRoute('app_cyber_escape_level4');
            } else {
                $error = 'ACCESS DENIED: Buffer overflow not successful.';
            }
        }

        return $this->render('cyber_escape/level4.html.twig', [
            'success' => $session->get('level4_completed', false),
            'error' => $error,
        ]);
    }

    // LEVEL 05 - NETWORK SECURITY
    #[Route('/cyber-escape/level5', name: 'app_cyber_escape_level5', methods: ['GET', 'POST'])]
    public function level5(Request $request): Response
    {
        $session = $request->getSession();

        if (!$session->get('level4_completed', false)) {
            return $this->redirectToRoute('app_cyber_escape_level4');
        }

        $error = null;

        if ($request->isMethod('POST')) {
            $token = $request->request->get('_token', '');
            $ip = trim($request->request->get('ip', ''));
            $password = trim($request->request->get('password', ''));

            if (!$this->isCsrfTokenValid('level5', $token)) {
                $error = 'Invalid security token.';
            } elseif (
                hash_equals('10.0.0.66', $ip) &&
                hash_equals('N3T_Sh13ld', $password)
            ) {
                $session->set('level5_completed', true);
                return $this->redirectToRoute('app_cyber_escape_level5');
            } else {
                $error = 'Incorrect IP address or password.';
            }
        }

        return $this->render('cyber_escape/level5.html.twig', [
            'success' => $session->get('level5_completed', false),
            'error' => $error,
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
    $session->remove('level3_completed');
    $session->remove('level4_completed');
    $session->remove('level5_completed');
    $session->remove('forensics_stage');

    $session->getFlashBag()->clear();

    return new Response('', Response::HTTP_NO_CONTENT);
}

}

