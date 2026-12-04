<?php

namespace App\Service;

final class MockExpositionProvider implements ExpositionProviderInterface
{
    /**
     * @var array<int,array{id:int,title:string,category:string,period:string,shortDescription:string,description:string,achievements:string[],events:string[]}>
     */
    private const EXPOSITIONS = [
        [
            'id' => 1,
            'title' => 'Mapping the Human Genome',
            'category' => 'Science',
            'period' => '2003-2026',
            'shortDescription' => 'From the first draft genome to personalized medicine breakthroughs.',
            'description' => 'This exhibition traces how decoding human DNA transformed biology, medicine, and ethics. It highlights collaborative science and the rapid growth of genomic tools.',
            'achievements' => [
                'Completion of the Human Genome Project reference sequence.',
                'Falling sequencing costs enabling clinical genomics.',
                'Gene-editing research accelerating therapeutic discovery.',
            ],
            'events' => [
                '2003: Human Genome Project declared essentially complete.',
                '2012: CRISPR-Cas9 adapted as a programmable gene-editing tool.',
                '2026: Genomic screening expands in preventive healthcare.',
            ],
        ],
        [
            'id' => 2,
            'title' => 'Reusable Rockets and Beyond',
            'category' => 'Technology',
            'period' => '2008-2035',
            'shortDescription' => 'How reusable launch systems changed access to space.',
            'description' => 'Reusable rockets reduced launch costs and opened new possibilities for satellites, science missions, and future exploration. The exhibition connects engineering, economics, and ambition.',
            'achievements' => [
                'First orbital-class rocket booster landings.',
                'Commercial launch cadence enabling global connectivity.',
                'New platforms supporting lunar and deep-space missions.',
            ],
            'events' => [
                '2015: First successful orbital booster landing.',
                '2020s: Mega-constellations reshape communications.',
                '2030s: Reusability becomes standard for heavy launch.',
            ],
        ],
        [
            'id' => 3,
            'title' => 'The Rise of Artificial Intelligence',
            'category' => 'Technology',
            'period' => '2012-2046',
            'shortDescription' => 'Machine learning systems reshaping work, creativity, and science.',
            'description' => 'From image recognition to generative models, AI became a general-purpose technology. This exhibition examines capabilities, limits, and the human choices behind deployment.',
            'achievements' => [
                'Deep learning breakthroughs in vision and language.',
                'AI-assisted discovery in protein science and materials.',
                'Wider access to AI tools for education and creativity.',
            ],
            'events' => [
                '2012: Deep neural networks transform image recognition.',
                '2023: Generative AI reaches mainstream adoption.',
                '2046: AI governance and collaboration remain global priorities.',
            ],
        ],
        [
            'id' => 4,
            'title' => 'Global Health Mobilization',
            'category' => 'Health',
            'period' => '2006-2030',
            'shortDescription' => 'Pandemic response, vaccines, and public health cooperation.',
            'description' => 'Humanity faced emerging diseases with new scientific tools and international coordination. The exhibition shows how research, logistics, and community action intersect in global health.',
            'achievements' => [
                'Rapid mRNA vaccine platform development.',
                'Global genomic surveillance of pathogens.',
                'Improved coordination for emergency health response.',
            ],
            'events' => [
                '2009: H1N1 pandemic tests global preparedness.',
                '2020: COVID-19 drives unprecedented vaccine development.',
                '2030: Preparedness frameworks emphasize equity and speed.',
            ],
        ],
        [
            'id' => 5,
            'title' => 'Climate Action and Clean Energy',
            'category' => 'Environment',
            'period' => '2015-2045',
            'shortDescription' => 'The transition toward cleaner energy and resilient societies.',
            'description' => 'This exhibition presents efforts to reduce emissions, adapt to climate change, and redesign energy systems. It balances technological progress with social and political challenges.',
            'achievements' => [
                'Large-scale deployment of solar and wind power.',
                'Improved battery storage and grid management.',
                'International agreements shaping climate policy.',
            ],
            'events' => [
                '2015: Paris Agreement establishes global climate goals.',
                '2024: Renewable capacity growth accelerates worldwide.',
                '2045: Net-zero pathways reshape cities and industry.',
            ],
        ],
        [
            'id' => 6,
            'title' => 'Cultural Memory in the Digital Age',
            'category' => 'Culture',
            'period' => '2006-2040',
            'shortDescription' => 'Preserving art, language, and heritage through digital tools.',
            'description' => 'Digital archives, 3D scanning, and immersive media changed how cultures preserve and share memory. The exhibition explores access, preservation, and identity in a connected world.',
            'achievements' => [
                'Mass digitization of museum and library collections.',
                '3D preservation of endangered heritage sites.',
                'Immersive experiences broadening cultural participation.',
            ],
            'events' => [
                '2008: Major institutions expand open digital archives.',
                '2021: Virtual exhibitions reach global audiences.',
                '2040: Digital heritage becomes part of everyday education.',
            ],
        ],
    ];

    /**
     * @return array<int,array{id:int,title:string,category:string,period:string,shortDescription:string,description:string,achievements:string[],events:string[]}>
     */
    public function all(): array
    {
        return self::EXPOSITIONS;
    }

    /**
     * @return array{id:int,title:string,category:string,period:string,shortDescription:string,description:string,achievements:string[],events:string[]}|null
     */
    public function find(int $id): ?array
    {
        foreach (self::EXPOSITIONS as $exposition) {
            if ($exposition['id'] === $id) {
                return $exposition;
            }
        }

        return null;
    }

    /**
     * @return array<int,array{id:int,title:string,category:string,period:string,shortDescription:string,description:string,achievements:string[],events:string[]}>
     */
    public function search(string $query, ?string $category = null, ?string $year = null): array
    {
        $query = trim(mb_strtolower($query));
        $category = $category !== null ? trim(mb_strtolower($category)) : null;
        $year = $year !== null ? trim($year) : null;

        $results = [];
        foreach (self::EXPOSITIONS as $exposition) {
            if ($category !== null && $category !== '' && mb_strtolower($exposition['category']) !== $category) {
                continue;
            }

            if ($year !== null && $year !== '' && !$this->matchesYear($exposition['period'], $year)) {
                continue;
            }

            if ($query === '') {
                $results[] = $exposition;
                continue;
            }

            $haystack = mb_strtolower(implode(' ', [
                $exposition['title'],
                $exposition['category'],
                $exposition['period'],
                $exposition['shortDescription'],
                $exposition['description'],
                implode(' ', $exposition['achievements']),
                implode(' ', $exposition['events']),
            ]));

            if (str_contains($haystack, $query)) {
                $results[] = $exposition;
            }
        }

        return $results;
    }

    private function matchesYear(string $period, string $year): bool
    {
        if (!preg_match('/^\d{4}$/', $year)) {
            return str_contains($period, $year);
        }

        $target = (int) $year;
        if (preg_match('/(\d{4})\s*-\s*(\d{4})/', $period, $matches)) {
            return $target >= (int) $matches[1] && $target <= (int) $matches[2];
        }

        if (preg_match('/(\d{4})/', $period, $matches)) {
            return $target === (int) $matches[1];
        }

        return false;
    }
}
