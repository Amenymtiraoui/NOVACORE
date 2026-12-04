<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Temoignage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LivreDorTest extends WebTestCase
{
    public function testDepotIncompletEstRefuseEtNeCreeRien(): void
    {
        $client = static::createClient();
        $em = self::getContainer()->get(EntityManagerInterface::class);
        $avant = $em->getRepository(Temoignage::class)->count([]);

        $crawler = $client->request('GET', '/livre-dor');
        self::assertResponseIsSuccessful();
        $token = (string) $crawler->filter('input[name="temoignage[_token]"]')->attr('value');

        $crawler = $client->request('POST', '/livre-dor', [
            'temoignage' => [
                'pseudo' => '',
                'message' => '',
                '_token' => $token,
            ],
        ], [], [
            'HTTP_SEC_FETCH_SITE' => 'same-origin',
            'HTTP_ORIGIN' => 'http://localhost',
        ]);

        self::assertResponseIsSuccessful();
        self::assertGreaterThan(0, $crawler->filter('.mh-form-error')->count());
        self::assertSame($avant, $em->getRepository(Temoignage::class)->count([]));
    }

    public function testDepotCompletEntreEnModerationJamaisPublieAutomatiquement(): void
    {
        $client = static::createClient();
        $em = self::getContainer()->get(EntityManagerInterface::class);
        $pseudo = 'Testeur PHPUnit '.uniqid();

        $crawler = $client->request('GET', '/livre-dor');
        $token = (string) $crawler->filter('input[name="temoignage[_token]"]')->attr('value');

        $client->request('POST', '/livre-dor', [
            'temoignage' => [
                'pseudo' => $pseudo,
                'message' => 'Temoignage depose par la suite de tests PHPUnit.',
                '_token' => $token,
            ],
        ], [], [
            'HTTP_SEC_FETCH_SITE' => 'same-origin',
            'HTTP_ORIGIN' => 'http://localhost',
        ]);

        self::assertResponseRedirects('/livre-dor');

        $em->clear();
        $deposes = $em->getRepository(Temoignage::class)->findBy(['pseudo' => $pseudo]);
        self::assertCount(1, $deposes);
        self::assertFalse($deposes[0]->isValide());

        // Jamais publie automatiquement sur la page publique.
        $client->request('GET', '/livre-dor');
        self::assertResponseIsSuccessful();
        self::assertStringNotContainsString($pseudo, (string) $client->getResponse()->getContent());

        // Nettoyage de la base de test.
        foreach ($deposes as $temoignage) {
            $em->remove($temoignage);
        }
        $em->flush();
    }
}
