<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\DataFixtures\AppFixtures;
use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class SecurityTest extends WebTestCase
{
    public function testHachageMotDePasse(): void
    {
        self::bootKernel();
        $users = self::getContainer()->get(UserRepository::class);
        $hasher = self::getContainer()->get(UserPasswordHasherInterface::class);

        $admin = $users->findOneBy(['email' => AppFixtures::ADMIN_EMAIL]);
        self::assertInstanceOf(User::class, $admin);
        self::assertNotSame(AppFixtures::ADMIN_PASSWORD, $admin->getPassword());
        self::assertTrue($hasher->isPasswordValid($admin, AppFixtures::ADMIN_PASSWORD));
        self::assertFalse($hasher->isPasswordValid($admin, 'mauvais-mot-de-passe'));
    }

    public function testAccesAdminRefuseSansSession(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin');

        self::assertResponseRedirects('/connexion');
    }

    public function testConnexionDeconnexionEtProtectionCsrf(): void
    {
        $client = static::createClient([], ['REMOTE_ADDR' => '10.0.0.10']);

        // Formulaire de connexion : presence du jeton CSRF.
        $crawler = $client->request('GET', '/connexion');
        self::assertResponseIsSuccessful();
        $tokenConnexion = (string) $crawler->filter('input[name="_csrf_token"]')->attr('value');
        self::assertNotSame('', $tokenConnexion);

        // Envoi sans origine valide ni Sec-Fetch-Site : rejete par la protection CSRF.
        $client->request('POST', '/connexion', [
            'email' => AppFixtures::ADMIN_EMAIL,
            'password' => AppFixtures::ADMIN_PASSWORD,
            '_csrf_token' => 'jeton-invalide',
        ], [], [
            'HTTP_SEC_FETCH_SITE' => 'cross-site',
        ]);
        self::assertResponseRedirects('/connexion');

        // Connexion legitime depuis la meme origine.
        $client->request('POST', '/connexion', [
            'email' => AppFixtures::ADMIN_EMAIL,
            'password' => AppFixtures::ADMIN_PASSWORD,
            '_csrf_token' => $tokenConnexion,
        ], [], [
            'HTTP_SEC_FETCH_SITE' => 'same-origin',
            'HTTP_ORIGIN' => 'http://localhost',
        ]);
        self::assertResponseRedirects('/');

        // Acces au tableau de bord /admin autorise.
        $crawler = $client->request('GET', '/admin');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Tableau de bord', (string) $client->getResponse()->getContent());

        // Deconnexion sans en-tete same-origin / CSRF valide : refusee (403).
        $client->request('POST', '/deconnexion', [
            '_csrf_token' => 'jeton-invalide',
        ], [], [
            'HTTP_SEC_FETCH_SITE' => 'cross-site',
        ]);
        self::assertResponseStatusCodeSame(403);

        // Deconnexion valide via le formulaire du bandeau.
        $client->request('GET', '/');
        $crawlerHome = $client->getCrawler();
        $tokenLogout = (string) $crawlerHome->filter('form[action="/deconnexion"] input[name="_csrf_token"]')->attr('value');

        $client->request('POST', '/deconnexion', [
            '_csrf_token' => $tokenLogout,
        ], [], [
            'HTTP_SEC_FETCH_SITE' => 'same-origin',
            'HTTP_ORIGIN' => 'http://localhost',
        ]);
        self::assertResponseRedirects('/');

        // Apres deconnexion, /admin est de nouveau refuse.
        $client->request('GET', '/admin');
        self::assertResponseRedirects('/connexion');
    }

    public function testLimitationDesTentatives(): void
    {
        // Adresse IP dediee pour ne pas perturber les autres tests.
        $ip = '10.99.99.'.random_int(1, 200);
        $client = static::createClient([], ['REMOTE_ADDR' => $ip]);

        $crawler = $client->request('GET', '/connexion');
        $token = (string) $crawler->filter('input[name="_csrf_token"]')->attr('value');

        for ($i = 0; $i < 6; ++$i) {
            $client->request('POST', '/connexion', [
                'email' => AppFixtures::ADMIN_EMAIL,
                'password' => 'mot-de-passe-errone',
                '_csrf_token' => $token,
            ], [], [
                'HTTP_SEC_FETCH_SITE' => 'same-origin',
                'HTTP_ORIGIN' => 'http://localhost',
            ]);
            self::assertResponseRedirects('/connexion');
        }

        $client->request('GET', '/connexion');
        self::assertResponseIsSuccessful();
        $contenu = (string) $client->getResponse()->getContent();
        self::assertStringContainsString('tentatives', mb_strtolower($contenu));
    }
}
