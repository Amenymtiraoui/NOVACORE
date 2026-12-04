<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Exposition;
use App\Entity\Oeuvre;
use App\Entity\Salle;
use App\Entity\Visite;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RoutesPubliquesTest extends WebTestCase
{
    public function testToutesLesRoutesPubliquesRepondent200(): void
    {
        $client = static::createClient();
        $em = self::getContainer()->get(EntityManagerInterface::class);

        $salle = $em->getRepository(Salle::class)->findOneBy([]);
        $oeuvre = $em->getRepository(Oeuvre::class)->findOneBy([]);
        $visite = $em->getRepository(Visite::class)->findOneBy([]);
        $exposition = $em->getRepository(Exposition::class)->findOneBy([]);

        self::assertNotNull($salle);
        self::assertNotNull($oeuvre);
        self::assertNotNull($visite);
        self::assertNotNull($exposition);

        $routes = [
            '/',
            '/salles',
            '/salles/'.$salle->getSlug(),
            '/oeuvres/'.$oeuvre->getSlug(),
            '/frise',
            '/souvenirs',
            '/visites',
            '/visites/'.$visite->getSlug(),
            '/expositions',
            '/expositions/'.$exposition->getSlug(),
            '/insolite',
            '/recherche',
            '/livre-dor',
            '/a-propos',
            '/connexion',
        ];

        foreach ($routes as $url) {
            $client->request('GET', $url);
            self::assertResponseIsSuccessful("La route $url doit repondre 200.");
        }
    }

    public function testAdressesInconnuesRepondent404(): void
    {
        $client = static::createClient();

        $inconnues = [
            '/salles/inconnue',
            '/oeuvres/inconnue',
            '/visites/inconnue',
            '/expositions/inconnue',
            '/page-qui-n-existe-pas',
        ];

        foreach ($inconnues as $url) {
            $client->request('GET', $url);
            self::assertResponseStatusCodeSame(404, "La route $url doit repondre 404.");
        }
    }
}
