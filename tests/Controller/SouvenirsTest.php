<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Oeuvre;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SouvenirsTest extends WebTestCase
{
    public function testPageSouvenirsEtCoherenceDuQuiz(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/souvenirs');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Les souvenirs qui s\'effacent');
        self::assertSelectorTextContains('[data-souvenirs-target="compteur"]', 'Aucun souvenir restauré pour l\'instant.');
        self::assertCount(18, $crawler->filter('.mh-quiz__etape'));
        self::assertCount(18, $crawler->filter('article[data-souvenirs-target="memory"].mh-fuzzy'));
        self::assertCount(1, $crawler->filter('#mh-tout-reveler'));
        self::assertCount(18, $crawler->filter('.mh-quiz__origine a[href^="/oeuvres/"]'));

        // Simulation exacte de la correspondance question -> bonne reponse -> oeuvre voilee :
        // chaque bonne reponse leve le voile d'une oeuvre distincte et fait avancer le compteur jusqu'a 18.
        $slugsVoiles = $crawler->filter('article[data-souvenirs-target="memory"]')
            ->each(static fn ($node): string => (string) $node->attr('data-slug'));
        self::assertCount(18, array_unique($slugsVoiles));

        $restaures = [];
        $etapes = $crawler->filter('.mh-quiz__etape');
        foreach ($etapes as $element) {
            $bonneReponse = (int) $element->getAttribute('data-bonne-reponse');
            $souvenir = $element->getAttribute('data-souvenir');

            self::assertGreaterThanOrEqual(0, $bonneReponse);
            self::assertLessThan(4, $bonneReponse);
            self::assertContains($souvenir, $slugsVoiles);

            $restaures[$souvenir] = true;
        }

        self::assertCount(18, $restaures);
    }

    public function testDonneesSouvenirsAvecBase(): void
    {
        self::bootKernel();
        $em = self::getContainer()->get(EntityManagerInterface::class);
        $repo = $em->getRepository(Oeuvre::class);

        /** @var list<array<string, mixed>> $questions */
        $questions = require dirname(__DIR__, 2).'/src/Data/souvenirs.php';
        self::assertCount(18, $questions);

        $futures = [];
        foreach ($repo->findImaginees() as $oeuvre) {
            $futures[$oeuvre->getSlug()] = $oeuvre;
        }

        $reelles = [];
        foreach ($repo->findBy(['imagine' => false]) as $oeuvre) {
            $reelles[$oeuvre->getTitre()] = $oeuvre;
        }

        $souvenirsVus = [];
        foreach ($questions as $question) {
            self::assertIsArray($question['reponses']);
            self::assertCount(4, $question['reponses']);
            self::assertIsInt($question['bonneReponse']);
            self::assertGreaterThanOrEqual(0, $question['bonneReponse']);
            self::assertLessThan(4, $question['bonneReponse']);

            $slug = (string) $question['souvenir'];
            self::assertArrayHasKey($slug, $futures);
            $souvenirsVus[$slug] = true;

            $titreReel = (string) $question['oeuvreReelle'];
            self::assertArrayHasKey($titreReel, $reelles);
        }

        self::assertCount(18, $souvenirsVus);
    }
}
