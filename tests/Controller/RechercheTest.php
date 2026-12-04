<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Salle;
use App\Enum\OrigineOeuvre;
use App\Enum\TypeOeuvre;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class RechercheTest extends WebTestCase
{
    public function testSixFiltresEtPagination(): void
    {
        $client = static::createClient();
        $em = self::getContainer()->get(EntityManagerInterface::class);
        $salle = $em->getRepository(Salle::class)->findOneBy(['slug' => 'sante']);
        self::assertNotNull($salle);

        // Page 1 sans filtre : 12 cartes affichees et pagination active.
        $crawler = $client->request('GET', '/recherche');
        self::assertResponseIsSuccessful();
        self::assertCount(12, $crawler->filter('article.mh-oeuvre-carte'));
        self::assertGreaterThan(0, $crawler->filter('.mh-pagination')->count());

        // Filtre 1 : mot-cle q.
        $crawler = $client->request('GET', '/recherche?q=proteine');
        self::assertResponseIsSuccessful();
        $nbMot = $crawler->filter('article.mh-oeuvre-carte')->count();
        self::assertGreaterThan(0, $nbMot);
        self::assertLessThan(12, $nbMot);

        // Filtre 2 : salle.
        $crawler = $client->request('GET', '/recherche?salle=sante');
        self::assertResponseIsSuccessful();
        self::assertSame($salle->getOeuvres()->count(), $crawler->filter('article.mh-oeuvre-carte')->count());

        // Filtre 3 : type.
        $crawler = $client->request('GET', '/recherche?type='.TypeOeuvre::Decouverte->value);
        self::assertResponseIsSuccessful();
        self::assertGreaterThan(0, $crawler->filter('article.mh-oeuvre-carte')->count());

        // Filtre 4 : origine.
        $crawler = $client->request('GET', '/recherche?origine='.OrigineOeuvre::Hasard->value);
        self::assertResponseIsSuccessful();
        self::assertGreaterThan(0, $crawler->filter('article.mh-oeuvre-carte')->count());

        // Filtre 5 : periode anneeMin / anneeMax.
        $crawler = $client->request('GET', '/recherche?anneeMin=2027&anneeMax=2046');
        self::assertResponseIsSuccessful();
        self::assertGreaterThan(0, $crawler->filter('article.mh-oeuvre-carte')->count());
        self::assertGreaterThan(0, $crawler->filter('.mh-badge--imagine')->count());

        // Filtre 6 : insolite.
        $crawler = $client->request('GET', '/recherche?insolite=1');
        self::assertResponseIsSuccessful();
        self::assertSame(12, $crawler->filter('article.mh-oeuvre-carte')->count());

        // Pagination en conservant le filtre insolite=1 : 15 insolites -> 3 sur page 2.
        $crawler = $client->request('GET', '/recherche?insolite=1&page=2');
        self::assertResponseIsSuccessful();
        self::assertSame(3, $crawler->filter('article.mh-oeuvre-carte')->count());
    }

    public function testFiltresInvalidesEtRechercheVide(): void
    {
        $client = static::createClient();

        // Filtres invalides : aucune erreur serveur, la page reste exploitable.
        $client->request('GET', '/recherche?anneeMin=abc&anneeMax=xyz&type=inexistant&origine=faux&salle=inconnue&insolite=peutetre&page=999');
        self::assertResponseIsSuccessful();

        // Recherche vide : message d'aide .mh-empty.
        $crawler = $client->request('GET', '/recherche?q=zzzzintrouvable999');
        self::assertResponseIsSuccessful();
        self::assertCount(0, $crawler->filter('article.mh-oeuvre-carte'));
        self::assertGreaterThan(0, $crawler->filter('.mh-empty')->count());
    }
}
